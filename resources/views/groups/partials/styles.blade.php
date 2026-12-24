    <style>
        .group-locked-banner { display: flex; align-items: center; gap: 14px; flex-wrap: wrap; padding: 16px 18px; margin-bottom: 18px; border-radius: 16px; border: 1px solid rgba(242, 169, 59, .45); background: rgba(242, 169, 59, .12); }
        .group-locked-banner > i { font-size: 1.6rem; color: #F2A93B; }
        .group-locked-banner > div { flex: 1; min-width: 220px; display: flex; flex-direction: column; gap: 2px; font-size: .86rem; color: var(--muted); }
        .group-locked-banner strong { color: var(--text); font-size: .95rem; }
        .btn-secondary { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 18px; border: 1px solid var(--line); border-radius: 10px; background: var(--bg-soft); color: var(--text); font-weight: 700; font-size: .88rem; text-decoration: none; cursor: pointer; }
        .btn-secondary.btn-sm { padding: 7px 13px; font-size: .8rem; }
        .btn-secondary:hover { border-color: var(--primary); color: var(--primary); }
        .live-limit { padding: 14px 16px; margin-bottom: 16px; border-radius: 14px; border: 1px solid var(--line, rgba(127, 127, 127, .25)); }
        .live-limit.is-empty { border-color: rgba(242, 169, 59, .55); background: rgba(242, 169, 59, .12); }
        .live-limit-head { display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; font-size: .9rem; color: var(--text); }
        .live-limit-head span { font-weight: 700; white-space: nowrap; }
        .live-limit progress { width: 100%; height: 8px; margin: 10px 0 8px; accent-color: var(--primary); }
        .live-limit p { margin: 0; font-size: .82rem; line-height: 1.5; color: var(--muted); }
        .live-limit a { color: var(--primary); font-weight: 600; }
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
            min-width: 0;
        }

        .panel {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 20px;
            box-shadow: var(--shadow-sm);
        }

        .panel-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 14px; }

        .panel-head h2 {
            font-size: 1.02rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0;
            color: var(--text);
        }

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

        .task-form { display: flex; flex-wrap: wrap; align-items: flex-end; gap: 12px; padding: 14px; margin-bottom: 8px; border: 1px solid var(--line); border-radius: 14px; background: var(--bg-soft); }
        .task-field { flex: 1 1 190px; min-width: 0; display: flex; flex-direction: column; gap: 6px; }
        .task-field.is-wide { flex: 2 1 260px; }
        .task-field > span { font-size: .78rem; font-weight: 700; color: var(--muted); }
        .task-field input, .task-field select { width: 100%; min-width: 0; height: 42px; padding: 0 12px; border: 1px solid var(--line); border-radius: 10px; background: var(--card); color: var(--text); font: inherit; font-size: .88rem; text-overflow: ellipsis; }
        .task-field input:focus, .task-field select:focus { outline: 2px solid var(--primary); outline-offset: 1px; }
        .task-form .btn-primary { flex: 0 0 auto; height: 42px; justify-content: center; }
        .task-empty { display: flex; align-items: center; justify-content: center; gap: 10px; padding: 22px 16px; margin-top: 10px; border: 1px dashed var(--line); border-radius: 14px; color: var(--muted); font-size: .88rem; text-align: center; }
        .task-empty i { font-size: 1.3rem; }

        .task-list { display: flex; flex-direction: column; gap: 12px; margin-top: 14px; }
        .task-card { --tone: var(--primary); --tone-soft: var(--primary-soft); display: flex; align-items: flex-start; gap: 14px; padding: 14px 16px; border: 1px solid var(--line); border-left: 4px solid var(--tone); border-radius: 14px; background: var(--card); }
        .task-card.is-done { --tone: var(--mint); --tone-soft: var(--mint-soft); }
        .task-card.is-late, .task-card.is-live { --tone: var(--coral); --tone-soft: var(--coral-soft); }
        .task-card.is-off { --tone: var(--muted); --tone-soft: var(--bg-soft); }
        .task-icon { flex: 0 0 40px; height: 40px; display: grid; place-items: center; border-radius: 12px; background: var(--tone-soft); color: var(--tone); font-size: 1.15rem; }
        .task-body { flex: 1; min-width: 0; }
        .task-top { display: flex; flex-wrap: wrap; align-items: center; gap: 6px 10px; }
        .task-top h3 { margin: 0; font-size: .96rem; font-weight: 700; line-height: 1.35; color: var(--text); overflow-wrap: anywhere; }
        .task-chip { display: inline-flex; align-items: center; gap: 6px; padding: 3px 10px; border-radius: 999px; background: var(--tone-soft); color: var(--text); font-size: .74rem; font-weight: 700; white-space: nowrap; }
        .task-chip::before { content: ''; width: 7px; height: 7px; border-radius: 50%; background: var(--tone); }
        .task-meta { display: flex; flex-wrap: wrap; gap: 4px 14px; margin-top: 6px; font-size: .82rem; color: var(--muted); }
        .task-progress { display: flex; flex-wrap: wrap; align-items: center; gap: 6px 12px; margin-top: 10px; font-size: .82rem; font-weight: 600; color: var(--text); }
        .task-progress progress { flex: 1 1 140px; min-width: 0; height: 8px; border: 0; border-radius: 999px; overflow: hidden; appearance: none; background: var(--line); }
        .task-progress progress::-webkit-progress-bar { background: var(--line); }
        .task-progress progress::-webkit-progress-value { background: var(--tone); }
        .task-progress progress::-moz-progress-bar { background: var(--tone); }
        .task-pending { margin-top: 8px; font-size: .82rem; color: var(--muted); }
        .task-pending summary { cursor: pointer; font-weight: 600; }
        .task-pending div { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 8px; }
        .task-pending div span { padding: 3px 10px; border: 1px solid var(--line); border-radius: 999px; background: var(--bg-soft); color: var(--text); }
        .task-actions { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 8px; }

        @media (max-width: 560px) {
            .task-form .btn-primary { flex: 1 1 100%; }
            .task-card { flex-wrap: wrap; gap: 12px; padding: 14px; }
            .task-body { flex-basis: calc(100% - 52px); }
            .task-actions { flex-basis: 100%; }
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
