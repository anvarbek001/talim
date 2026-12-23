    <style>
        .group-locked-banner { display: flex; align-items: center; gap: 14px; flex-wrap: wrap; padding: 16px 18px; margin-bottom: 18px; border-radius: 16px; border: 1px solid rgba(242, 169, 59, .45); background: rgba(242, 169, 59, .12); }
        .group-locked-banner > i { font-size: 1.6rem; color: #F2A93B; }
        .group-locked-banner > div { flex: 1; min-width: 220px; display: flex; flex-direction: column; gap: 2px; font-size: .86rem; color: var(--muted); }
        .group-locked-banner strong { color: var(--text); font-size: .95rem; }
        .group-grid-2 {
            display: grid;
            grid-template-columns: 1.3fr 1fr;
            gap: 20px;
            align-items: start;
        }

        @media (max-width: 900px) {
            .group-grid-2 {
                grid-template-columns: 1fr;
            }
        }

        .group-col {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .panel {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 20px;
            box-shadow: var(--shadow-sm);
        }

        .panel-head h2 {
            font-size: 1.02rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
            color: var(--text);
        }

        .session-form {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 6px;
        }

        .session-form input[type="text"] {
            flex: 1 1 220px;
        }

        .session-form input,
        .copy-row input {
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 9px 12px;
            font-size: .85rem;
            background: var(--bg);
            color: var(--text);
        }

        .hint-text {
            font-size: .76rem;
            color: var(--muted);
            margin: 4px 0 14px;
        }

        .hint-label {
            display: block;
            font-size: .78rem;
            font-weight: 700;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: .03em;
            margin-bottom: 6px;
        }

        .copy-row {
            display: flex;
            gap: 8px;
        }

        .copy-row input {
            flex: 1;
        }

        .btn-sm {
            padding: 8px 14px !important;
            font-size: .8rem !important;
        }

        .empty-inline {
            color: var(--muted);
            font-size: .85rem;
            padding: 10px 0;
        }

        .session-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 10px;
        }

        .session-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 12px 14px;
        }

        .session-item-main {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .status-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .status-live {
            background: var(--coral);
            box-shadow: 0 0 0 4px var(--coral-soft);
            animation: pulse-dot 1.4s infinite;
        }

        .status-scheduled {
            background: var(--amber);
        }

        .status-ended {
            background: var(--muted);
        }

        .status-canceled {
            background: var(--muted);
        }

        @keyframes pulse-dot {
            0% { box-shadow: 0 0 0 0 var(--coral-soft); }
            70% { box-shadow: 0 0 0 6px transparent; }
            100% { box-shadow: 0 0 0 0 transparent; }
        }

        .session-item-title {
            font-weight: 700;
            font-size: .9rem;
            color: var(--text);
        }

        .session-item-meta {
            font-size: .76rem;
            color: var(--muted);
        }

        .session-item-actions {
            display: flex;
            gap: 8px;
        }

        .member-list {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .member-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 0;
            border-bottom: 1px solid var(--line);
        }

        .member-item:last-child {
            border-bottom: none;
        }

        .member-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--primary-soft);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            flex-shrink: 0;
        }

        .member-info {
            flex: 1;
            min-width: 0;
        }

        .member-name {
            font-weight: 600;
            font-size: .85rem;
            color: var(--text);
        }

        .member-email {
            font-size: .76rem;
            color: var(--muted);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .icon-btn-sm {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            border: 1px solid var(--line);
            background: var(--card);
            color: var(--muted);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .icon-btn-sm:hover {
            background: var(--coral-soft);
            color: var(--coral);
            border-color: var(--coral-soft);
        }

        .btn-danger-outline {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: 10px;
            border: 1px solid var(--coral-soft);
            background: var(--coral-soft);
            color: var(--coral);
            font-weight: 700;
            font-size: .84rem;
        }

        .btn-danger-outline:hover {
            background: var(--coral);
            color: #fff;
        }

        .mine-alert-danger {
            background: var(--coral-soft);
            color: var(--coral);
        }
    </style>
