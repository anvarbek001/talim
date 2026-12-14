{{-- Bo'lim/mavzu va video dars sahifalari uchun umumiy stillar (forma, tugma, modal, toast). --}}
    <style>
        .page-head {
            margin-bottom: 22px;
        }

        .page-head h1 {
            font-size: 1.5rem;
            margin: 4px 0 6px;
        }

        .page-sub {
            color: var(--muted);
            font-size: .88rem;
            margin: 0;
            max-width: 620px;
        }

        .card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 24px;
            box-shadow: var(--shadow-sm);
            margin-bottom: 20px;
        }

        .card-head {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-bottom: 22px;
        }

        .card-title {
            font-weight: 700;
            font-size: 1.05rem;
        }

        .card-sub-text {
            font-size: .82rem;
            color: var(--muted);
            margin-top: 2px;
        }

        .step-badge {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            flex-shrink: 0;
            background: var(--primary-soft);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-family: 'Sora', sans-serif;
            font-size: .95rem;
        }

        .step-badge-alt {
            background: var(--amber-soft);
            color: #8A6100;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .field-label {
            font-size: .8rem;
            font-weight: 600;
            color: var(--muted);
        }

        .field-error {
            font-size: .76rem;
            color: var(--coral);
            margin-top: 2px;
        }

        .empty-hint {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 11px 13px;
            border-radius: 10px;
            background: var(--amber-soft);
            color: #8A6100;
            font-size: .84rem;
            border: 1px dashed #E0B24C;
        }

        .empty-hint i {
            flex-shrink: 0;
        }

        .empty-hint a {
            color: #8A6100;
            font-weight: 700;
            text-decoration: underline;
        }

        .empty-hint a:hover {
            color: #6B4A00;
        }

        .optional-tag {
            font-size: .7rem;
            font-weight: 600;
            color: var(--muted);
            text-transform: none;
            margin-left: 4px;
        }

        .mb-8 {
            margin-bottom: 8px;
        }

        .mb-12 {
            margin-bottom: 12px;
        }

        .mb-16 {
            margin-bottom: 16px;
        }

        .mb-20 {
            margin-bottom: 20px;
        }

        .select-control,
        .text-control {
            background: var(--bg-soft);
            border: 1.5px solid var(--line);
            border-radius: 10px;
            padding: 10px 12px;
            font-family: 'Inter', sans-serif;
            font-size: .88rem;
            color: var(--text);
            width: 100%;
            transition: .2s;
        }

        .select-control:focus,
        .text-control:focus {
            outline: none;
            border-color: var(--primary);
            background: var(--card);
            box-shadow: 0 0 0 3px var(--primary-soft);
        }

        textarea.text-control {
            resize: vertical;
            font-family: inherit;
        }

        /* Xatolik holati — validatsiyadan o'tmagan maydonlar */
        .input-invalid {
            border-color: var(--coral) !important;
            background: var(--coral-soft) !important;
            animation: shake .3s ease;
        }

        @keyframes shake {

            0%,
            100% {
                transform: translateX(0);
            }

            25% {
                transform: translateX(-4px);
            }

            75% {
                transform: translateX(4px);
            }
        }

        .form-grid {
            display: grid;
            gap: 14px;
        }

        .form-grid-2 {
            grid-template-columns: repeat(2, 1fr);
        }

        .form-grid-3 {
            grid-template-columns: repeat(3, 1fr);
        }

        /* Split row — Bo'lim / Mavzu side by side */
        .split-row {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            gap: 18px;
            align-items: stretch;
        }

        .split-col {
            background: var(--bg-soft);
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 16px;
        }

        .split-col-head {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 700;
            font-size: .88rem;
            margin-bottom: 14px;
            color: var(--text);
            flex-wrap: wrap;
            justify-content: flex-start;
        }

        .split-col-head .mode-toggle {
            margin-left: auto;
        }

        .split-col-head i {
            color: var(--primary);
        }

        /* Mode toggle — "Yangi yaratish" / "Mavjudga qo'shish" */
        .mode-toggle {
            display: inline-flex;
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 9px;
            padding: 3px;
            gap: 2px;
        }

        .mode-btn {
            border: none;
            background: none;
            padding: 6px 11px;
            border-radius: 7px;
            font-size: .74rem;
            font-weight: 600;
            color: var(--muted);
            transition: .15s;
        }

        .mode-btn.active {
            background: var(--primary-soft);
            color: var(--primary);
        }

        .field-hint {
            font-size: .74rem;
            color: var(--muted);
            margin-top: 6px;
        }

        .split-divider {
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--line);
            font-size: 1.2rem;
        }

        /* Upload grid — video / book side by side */
        .upload-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 20px;
        }

        .upload-col {
            min-width: 0;
        }

        #videoRows {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .video-row {
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 12px;
            background: var(--card);
        }

        .video-row-head {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
        }

        .video-title-input {
            flex: 1;
        }

        .video-source-toggle {
            width: 100%;
            margin-bottom: 10px;
        }

        .video-source-toggle .mode-btn {
            flex: 1;
            justify-content: center;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .video-url-panel {
            margin-top: 2px;
        }

        .field-hint-warning {
            color: #8A6100;
            background: var(--amber-soft);
            border: 1px dashed #E0B24C;
            border-radius: 8px;
            padding: 8px 10px;
            margin-top: 6px;
            display: flex;
            align-items: flex-start;
            gap: 6px;
        }

        .field-hint-warning i {
            margin-top: 1px;
            flex-shrink: 0;
        }

        .field-hint-warning span {
            min-width: 0;
            overflow-wrap: anywhere;
        }

        .field-hint-warning a {
            color: #8A6100;
            font-weight: 700;
            text-decoration: underline;
        }

        .field-hint-warning a:hover {
            color: #6B4A00;
        }

        .btn-icon-remove {
            flex-shrink: 0;
            width: 36px;
            height: 36px;
            border-radius: 9px;
            border: 1px solid var(--line);
            background: var(--bg-soft);
            color: var(--muted);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: .2s;
        }

        .btn-icon-remove:hover {
            border-color: var(--coral);
            color: var(--coral);
            background: var(--coral-soft, var(--bg-soft));
        }

        .dropzone {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            border: 1.5px dashed var(--line);
            border-radius: 14px;
            padding: 28px 16px;
            cursor: pointer;
            background: var(--bg-soft);
            transition: .2s;
            height: 100%;
        }

        .dropzone:hover,
        .dropzone.drag-over {
            border-color: var(--primary);
            background: var(--primary-soft);
        }

        .dropzone-alt:hover,
        .dropzone-alt.drag-over {
            border-color: var(--amber);
            background: var(--amber-soft);
        }

        .dropzone-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: var(--primary-soft);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            margin-bottom: 12px;
        }

        .dropzone-alt .dropzone-icon {
            background: var(--amber-soft);
            color: #8A6100;
        }

        .dropzone-text {
            font-weight: 600;
            font-size: .87rem;
        }

        .dropzone-text span {
            color: var(--primary);
        }

        .dropzone-hint {
            font-size: .74rem;
            color: var(--muted);
            margin-top: 4px;
        }

        .file-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-top: 12px;
        }

        .file-chip {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 10px;
            background: var(--bg-soft);
            border: 1px solid var(--line);
            font-size: .82rem;
            animation: fadeUp .3s ease both;
        }

        .file-chip i.file-icon {
            color: var(--primary);
            font-size: 1rem;
        }

        .file-chip .file-name {
            flex: 1;
            min-width: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            font-weight: 600;
        }

        .file-chip .file-size {
            color: var(--muted);
            font-size: .74rem;
            white-space: nowrap;
        }

        .file-chip .remove-file {
            color: var(--muted);
            font-size: 1rem;
            cursor: pointer;
            flex-shrink: 0;
        }

        .file-chip .remove-file:hover {
            color: var(--coral);
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn-ghost {
            padding: 11px 20px;
            border-radius: 10px;
            border: 1.5px solid var(--line);
            background: var(--card);
            color: var(--muted);
            font-weight: 600;
            font-size: .88rem;
        }

        .btn-ghost:hover {
            border-color: var(--text);
            color: var(--text);
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 22px;
            border-radius: 10px;
            border: none;
            background: var(--primary);
            color: #fff;
            font-weight: 700;
            font-size: .88rem;
            transition: .2s;
        }

        .btn-primary:hover {
            background: #5A4BD6;
        }

        .btn-primary:disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        /* Toast — xabar ko'rsatish (muvaffaqiyat / xatolik) */
        .toast-msg {
            position: fixed;
            left: 50%;
            bottom: 24px;
            transform: translate(-50%, 20px);
            background: var(--text);
            color: var(--bg);
            padding: 12px 20px;
            border-radius: 10px;
            font-size: .86rem;
            font-weight: 600;
            box-shadow: var(--shadow);
            opacity: 0;
            transition: opacity .25s ease, transform .25s ease;
            z-index: 999;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .toast-msg.show {
            opacity: 1;
            transform: translate(-50%, 0);
        }

        .toast-msg.toast-success {
            background: var(--mint);
            color: #fff;
        }

        .toast-msg.toast-error {
            background: var(--coral);
            color: #fff;
        }

        /* ===== MAVZULAR JADVALI ===== */
        .table-wrap {
            overflow-x: auto;
        }

        .topics-table {
            width: 100%;
            border-collapse: collapse;
            font-size: .86rem;
        }

        .topics-table th,
        .topics-table td {
            padding: 12px 14px;
            text-align: left;
            white-space: nowrap;
        }

        .topics-table th {
            color: var(--muted);
            font-size: .74rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .03em;
            border-bottom: 1.5px solid var(--line);
        }

        .topics-table tbody tr {
            border-bottom: 1px solid var(--line);
            transition: background .15s;
        }

        .topics-table tbody tr:last-child {
            border-bottom: none;
        }

        .topics-table tbody tr:hover {
            background: var(--bg-soft);
        }

        .topics-table td {
            color: var(--text);
        }

        .topic-title-cell {
            font-weight: 700;
        }

        .topic-desc-cell {
            color: var(--muted);
            white-space: normal;
            max-width: 260px;
        }

        .topics-filter { display: grid; gap: 10px; margin-bottom: 16px; }
        .topics-filter-chips { display: flex; flex-wrap: wrap; gap: 6px; }
        .tf-chip { display: inline-flex; align-items: center; gap: 6px; padding: 7px 12px; border-radius: 999px; border: 1px solid var(--line); background: transparent; color: var(--text); font-weight: 700; font-size: .8rem; cursor: pointer; transition: .15s; }
        .tf-chip span { font-size: .7rem; padding: 1px 7px; border-radius: 999px; background: var(--bg-soft, var(--line)); color: var(--muted); }
        .tf-chip:hover { border-color: var(--primary); }
        .tf-chip.is-active { background: var(--primary); border-color: var(--primary); color: #fff; }
        .tf-chip.is-active span { background: rgba(255, 255, 255, .25); color: #fff; }
        .topics-filter-row { display: grid; grid-template-columns: 200px 1fr; gap: 10px; }
        .tf-search { position: relative; }
        .tf-search i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--muted); }
        .tf-search .text-control { padding-left: 34px; }
        .topics-groups { display: grid; gap: 18px; }
        .science-group-head { display: flex; align-items: center; gap: 10px; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 1px solid var(--line); }
        .science-group-icon { width: 34px; height: 34px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; background: var(--primary-soft); color: var(--primary); }
        .science-group-title { font-weight: 800; font-size: 1.02rem; }
        .science-group-count { margin-left: auto; font-size: .76rem; color: var(--muted); }
        .section-block { border: 1px solid var(--line); border-radius: 14px; margin-bottom: 10px; overflow: hidden; }
        .section-block-head { display: flex; align-items: center; gap: 10px; padding: 10px 14px; background: var(--bg-soft, transparent); }
        .section-block-info { flex: 1; display: flex; flex-wrap: wrap; align-items: center; gap: 6px 12px; min-width: 0; }
        .section-block-title { font-weight: 800; }
        .section-block-title i { color: var(--primary); }
        .section-block-meta { display: inline-flex; flex-wrap: wrap; align-items: center; gap: 6px; font-size: .76rem; }
        .section-block-count { color: var(--muted); }
        .price-chip { font-weight: 700; font-size: .72rem; padding: 2px 8px; border-radius: 999px; background: var(--mint-soft); color: var(--mint); }
        .price-chip.is-paid { background: var(--amber-soft, #FFF3D6); color: #8A6100; }
        .topic-row { display: flex; align-items: center; gap: 10px; padding: 9px 14px; border-top: 1px solid var(--line); }
        .topic-row:hover { background: var(--bg-soft, rgba(0, 0, 0, .02)); }
        .topic-row-num { flex-shrink: 0; width: 24px; height: 24px; border-radius: 7px; background: var(--primary-soft); color: var(--primary); display: inline-flex; align-items: center; justify-content: center; font-size: .72rem; font-weight: 700; }
        .topic-row-body { flex: 1; min-width: 0; }
        .topic-row .topic-title-cell { font-weight: 700; font-size: .88rem; }
        .topic-row .topic-desc-cell { font-size: .78rem; color: var(--muted); margin-top: 2px; max-width: 720px; }
        .topics-no-match { margin-top: 10px; }
        .topics-groups [hidden], .topics-no-match[hidden] { display: none !important; }
        @media (max-width: 640px) { .topics-filter-row { grid-template-columns: 1fr; } .science-group-count { display: none; } }

        .topic-chip {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            background: var(--primary-soft);
            color: var(--primary);
            font-size: .74rem;
            font-weight: 700;
        }

        .text-end {
            text-align: right;
        }

        .row-actions {
            display: inline-flex;
            gap: 6px;
            justify-content: flex-end;
        }

        .icon-btn {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            border: 1.5px solid var(--line);
            background: var(--card);
            color: var(--muted);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: .95rem;
            transition: .15s;
        }

        .icon-btn-edit:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--primary-soft);
        }

        .icon-btn-delete:hover {
            border-color: var(--coral);
            color: var(--coral);
            background: var(--coral-soft);
        }

        /* ===== TAHRIRLASH MODALI ===== */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(20, 18, 35, .5);
            align-items: center;
            justify-content: center;
            padding: 20px;
            z-index: 1000;
        }

        .modal-overlay.show {
            display: flex;
        }

        .modal-box {
            background: var(--card);
            border-radius: 18px;
            box-shadow: var(--shadow);
            width: 100%;
            max-width: 560px;
            max-height: 90vh;
            overflow-y: auto;
            animation: modalPop .2s ease;
        }

        @keyframes modalPop {
            from {
                transform: scale(.96);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .modal-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 20px 22px;
            border-bottom: 1px solid var(--line);
        }

        .modal-title {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 700;
            font-size: 1.02rem;
        }

        .modal-title i {
            color: var(--primary);
        }

        .modal-close {
            width: 32px;
            height: 32px;
            border-radius: 9px;
            border: none;
            background: var(--bg-soft);
            color: var(--muted);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .modal-close:hover {
            background: var(--coral-soft);
            color: var(--coral);
        }

        .modal-body {
            padding: 22px;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding: 18px 22px;
            border-top: 1px solid var(--line);
        }

        @media (max-width:640px) {
            .modal-actions {
                flex-direction: column-reverse;
            }

            .modal-actions .btn-ghost,
            .modal-actions .btn-primary {
                width: 100%;
                justify-content: center;
            }
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width:900px) {
            .form-grid-3 {
                grid-template-columns: repeat(2, 1fr);
            }

            .split-row {
                grid-template-columns: 1fr;
            }

            .split-divider {
                transform: rotate(90deg);
                padding: 4px 0;
            }
        }

        @media (max-width:640px) {
            .card {
                padding: 18px;
            }

            .form-grid-2 {
                grid-template-columns: 1fr;
            }

            .form-grid-3 {
                grid-template-columns: 1fr;
            }

            .upload-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .form-actions {
                flex-direction: column-reverse;
            }

            .btn-ghost,
            .btn-primary {
                width: 100%;
                justify-content: center;
            }

            .card-head {
                gap: 10px;
            }

            .page-head h1 {
                font-size: 1.25rem;
            }
        }
    </style>
