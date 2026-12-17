{{-- Headerdagi ism ranglari va obuna yorliqlari — qarang: user-name.blade.php --}}
    <style>
        .uname--premium,
        .uname--groups,
        .uname--groups-lg,
        .uname--groups-xl,
        .uname--games,
        .uname--student,
        .uname--student-plus {
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            color: transparent;
        }

        .uname--premium { background-image: linear-gradient(100deg, #B8860B, #F2C94C 35%, #FFE79A 50%, #F2C94C 65%, #B8860B); background-size: 200% auto; animation: uname-shine 4s linear infinite; }
        .uname--groups { background-image: linear-gradient(100deg, #0F9D8A, #2DD4BF); }
        .uname--groups-lg { background-image: linear-gradient(100deg, #2563EB, #60A5FA); }
        .uname--groups-xl { background-image: linear-gradient(100deg, #7C3AED, #C084FC); }
        .uname--games { background-image: linear-gradient(100deg, #16A34A, #4ADE80); }
        .uname--student { background-image: linear-gradient(100deg, #6C5CE7, #A29BFE); }
        .uname--student-plus { background-image: linear-gradient(100deg, #DB2777, #F472B6); }

        @keyframes uname-shine {
            to { background-position: 200% center; }
        }

        .uname-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            margin-left: 8px;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: .68rem;
            font-weight: 800;
            letter-spacing: .02em;
            line-height: 1.4;
            vertical-align: middle;
            white-space: nowrap;
            -webkit-text-fill-color: currentColor;
        }

        .uname-badge--premium { color: #5C4300; background: linear-gradient(100deg, #F2C94C, #FFE79A); box-shadow: 0 2px 10px rgba(242, 169, 59, .35); }
        .uname-badge--groups { color: #fff; background: #0F9D8A; }
        .uname-badge--groups-lg { color: #fff; background: #2563EB; }
        .uname-badge--groups-xl { color: #fff; background: #7C3AED; }
        .uname-badge--games { color: #fff; background: #16A34A; }
        .uname-badge--student { color: #fff; background: #6C5CE7; }
        .uname-badge--student-plus { color: #fff; background: #DB2777; }

        .sidebar-foot .uname-badge { margin-left: 0; margin-top: 2px; font-size: .62rem; padding: 2px 7px; }

        @media (prefers-reduced-motion: reduce) {
            .uname--premium { animation: none; }
        }
    </style>
