{{--
    O'qituvchi va o'quvchi kabinetlari uchun umumiy UI komponentlari.
    Ikkala layout'ga ham ulanadi — sahifalar bir xil sarlavha, tugma, bo'sh holat,
    filtr qatori va karta to'rini ishlatadi va shu sababli bir xil ko'rinadi.
    Sahifa ichidagi <style> bloklar bundan keyin keladi, shuning uchun kerak bo'lsa
    alohida sahifada ustidan yozish mumkin.
--}}
<style>
    h1,
    h2,
    h3,
    h4 {
        font-weight: 700;
        letter-spacing: -.01em;
    }

    /* ===== Sahifa sarlavhasi ===== */
    .page-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    /* Sarlavha va izoh <div>ga o'ralmagan sahifalarda ular ustma-ust turadi. */
    .page-head:not(:has(> div, > a)) {
        flex-direction: column;
        align-items: flex-start;
        gap: 0;
    }

    .page-head h1 {
        font-size: 1.5rem;
        line-height: 1.25;
        margin: 4px 0 6px;
    }

    .page-sub {
        color: var(--muted);
        font-size: .88rem;
        line-height: 1.55;
        margin: 0;
        max-width: 680px;
    }

    .page-head > a,
    .page-head > button,
    .page-head > .page-actions {
        flex-shrink: 0;
    }

    /* Karta sarlavhasi: belgi bilan sarlavha yonma-yon, chap tomonda turadi. */
    .card-head:has(> .step-badge) {
        justify-content: flex-start;
        gap: 12px;
    }

    /* ===== Tugmalar ===== */
    .btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 22px;
        border-radius: 10px;
        border: none;
        background: var(--primary);
        color: #fff;
        font-weight: 700;
        font-size: .88rem;
        line-height: 1.2;
        text-decoration: none;
        transition: .2s;
        cursor: pointer;
    }

    .btn-primary:hover,
    .btn-primary:focus {
        background: #5A4BD6;
        color: #fff;
    }

    .btn-ghost {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 9px;
        border: 1.5px solid var(--line);
        background: var(--card);
        color: var(--text);
        font-weight: 600;
        font-size: .82rem;
        line-height: 1.2;
        text-decoration: none;
        transition: .2s;
        cursor: pointer;
    }

    .btn-ghost:hover {
        border-color: var(--primary);
        color: var(--primary);
    }

    .btn-upgrade {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 22px;
        border-radius: 10px;
        background: var(--amber-soft);
        color: #8A6100;
        font-weight: 700;
        font-size: .88rem;
        text-decoration: none;
    }

    .mine-head {
        align-items: flex-end;
    }

    .mine-add-btn {
        flex-shrink: 0;
    }

    /* ===== Xabar ===== */
    .mine-alert {
        display: flex;
        align-items: center;
        gap: 10px;
        background: var(--mint-soft);
        color: var(--mint);
        border-radius: 12px;
        padding: 13px 16px;
        font-weight: 600;
        font-size: .88rem;
        margin-bottom: 20px;
    }

    /* ===== Bo'sh holat ===== */
    .mine-empty,
    .empty-state {
        background: var(--card);
        border: 1px dashed var(--line);
        border-radius: 18px;
        padding: 56px 24px;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
    }

    .mine-empty-icon,
    .empty-state-icon {
        width: 56px;
        height: 56px;
        border-radius: 16px;
        background: var(--primary-soft);
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 8px;
    }

    .mine-empty-title,
    .empty-state-title {
        font-weight: 700;
        font-size: 1.05rem;
        color: var(--text);
    }

    .mine-empty-sub,
    .empty-state-sub {
        color: var(--muted);
        font-size: .86rem;
        line-height: 1.55;
        max-width: 380px;
    }

    .mine-empty-sub + a,
    .mine-empty-sub + button,
    .empty-state-sub + a,
    .empty-state-sub + button {
        margin-top: 14px;
    }

    /* ===== Qidiruv / filtr qatori ===== */
    .mine-filter-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 20px;
    }

    .mine-filter-input {
        flex: 1 1 260px;
        border: 1px solid var(--line);
        border-radius: 10px;
        padding: 10px 14px;
        font-size: .86rem;
        background: var(--card);
        color: var(--text);
    }

    /* ===== Kartalar to'ri: bir qatordagi kartalar bir xil balandlikda,
       tugmalar esa har doim kartaning pastida bir chiziqda turadi. ===== */
    .mine-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(min(280px, 100%), 1fr));
        gap: 20px;
        align-items: stretch;
    }

    .card-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: auto;
    }

    @media (max-width: 767px) {
        .page-head {
            align-items: flex-start;
        }

        .page-head h1 {
            font-size: 1.25rem;
        }

        .mine-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
