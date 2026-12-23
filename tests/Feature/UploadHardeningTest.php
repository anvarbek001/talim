<?php

use App\Models\Group;
use App\Models\GroupInvite;
use App\Models\User;
use App\Notifications\GroupInviteNotification;
use App\Services\TestQuestionFileParser;
use App\Support\SafeOfficeUpload;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Excel;

/**
 * Builds a zip-based office file whose sheet XML is the given content.
 */
function officeZip(string $sheetXml, string $name = 'savollar.xlsx'): UploadedFile
{
    $path = tempnam(sys_get_temp_dir(), 'xlsx');
    $zip = new ZipArchive;
    $zip->open($path, ZipArchive::OVERWRITE);
    $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8"?><Types/>');
    $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);
    $zip->close();

    return new UploadedFile($path, $name, null, null, true);
}

test('office files with DOCTYPE or ENTITY declarations are rejected', function (string $xml) {
    SafeOfficeUpload::ensureSafe(officeZip($xml), 'questions_file');
})->with([
    'doctype' => '<?xml version="1.0"?><!DOCTYPE x [<!ENTITY e SYSTEM "file:///etc/passwd">]><x>&e;</x>',
    'lowercase entity' => '<?xml version="1.0"?><x><!entity e "a"></x>',
])->throws(ValidationException::class);

test('office files with non UTF-8 encodings such as ISO-2022 are rejected', function (string $xml) {
    SafeOfficeUpload::ensureSafe(officeZip($xml), 'questions_file');
})->with([
    'declared iso-2022' => '<?xml version="1.0" encoding="ISO-2022-JP"?><x/>',
    'escape sequence' => "<?xml version=\"1.0\"?><x>\x1B\$B</x>",
    'utf-16 nulls' => "<\0?\0x\0m\0l\0",
])->throws(ValidationException::class);

test('clean office files and unsupported extensions are handled', function () {
    SafeOfficeUpload::ensureSafe(officeZip('<?xml version="1.0" encoding="UTF-8"?><worksheet/>'), 'questions_file');

    expect(SafeOfficeUpload::excelReaderType(officeZip('<x/>', 'a.XLS')))->toBe(Excel::XLS)
        ->and(fn () => SafeOfficeUpload::ensureSafe(officeZip('<x/>', 'jadval.ods'), 'questions_file'))
        ->toThrow(ValidationException::class);
});

test('question file parser refuses a malicious xlsx before reading it', function () {
    $file = officeZip('<?xml version="1.0"?><!DOCTYPE x [<!ENTITY e SYSTEM "file:///etc/passwd">]><x>&e;</x>');

    app(TestQuestionFileParser::class)->parse($file);
})->throws(ValidationException::class, 'xavfsizlik');

test('requests carrying a file that PHP did not upload are rejected', function () {
    $forged = new UploadedFile(base_path('composer.json'), 'composer.json', null, UPLOAD_ERR_OK, false);

    $this->call('POST', '/login', [], [], ['avatar' => $forged])->assertStatus(400);
});

test('emails that mime would route to another domain are refused at registration', function () {
    $this->seed(RolePermissionSeeder::class);

    $this->post('/register', [
        'name' => 'Test',
        'email' => '"victim<x>"@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'role' => 'student',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('group invite subject is scrubbed of invalid UTF-8 and long whitespace', function () {
    $invite = new GroupInvite(['token' => 'abc123']);
    $invite->setRelation('group', new Group(['name' => "Mate\xFFmatika".str_repeat(' ', 5000).'guruh']));
    $invite->setRelation('invitedBy', new User(['name' => 'Ali']));

    $subject = (new GroupInviteNotification($invite))->toMail(new User)->subject;

    expect(mb_check_encoding($subject, 'UTF-8'))->toBeTrue()
        ->and($subject)->not->toContain('  ')
        ->and(mb_strlen($subject))->toBeLessThan(200);
});
