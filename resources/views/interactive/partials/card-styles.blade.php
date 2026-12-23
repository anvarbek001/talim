<style>
    .im-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(300px, 100%), 1fr)); gap: 14px; }
    .im-card { display: flex; gap: 14px; align-items: flex-start; margin: 0; padding: 18px; color: var(--text); text-decoration: none; transition: border-color .2s, transform .2s; }
    .im-card:hover { color: var(--text); border-color: var(--primary); transform: translateY(-3px); }
    .im-card-icon { width: 46px; height: 46px; flex-shrink: 0; border-radius: 13px; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; color: #fff; background: linear-gradient(120deg, #7C3AED, #2563EB); }
    .im-card-body { display: flex; flex-direction: column; gap: 4px; min-width: 0; color: var(--muted); font-size: .86rem; line-height: 1.5; }
    .im-card strong { color: var(--text); font-size: 1rem; line-height: 1.35; }
    .im-card em { margin-left: 4px; padding: 1px 7px; border-radius: 6px; font-style: normal; font-size: .72rem; color: var(--primary); background: var(--primary-soft); }
    @media (prefers-reduced-motion: reduce) { .im-card { transition: none; } .im-card:hover { transform: none; } }
</style>
