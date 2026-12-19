<style>
    .tasks-page {
        max-width: 480px;
        margin: 0 auto;
        padding: 16px 14px 100px;
        color: var(--ink, #172033);
    }

    .tasks-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 16px;
    }

    .tasks-heading {
        font-family: var(--serif, Georgia, serif);
        font-size: 28px;
        font-weight: 600;
        line-height: 1.2;
        margin: 0;
    }

    .tasks-count {
        font-size: 13px;
        color: var(--muted, #5b6577);
        margin-top: 2px;
    }

    .show-done-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 12px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 500;
        background: var(--surface, #ffffff);
        border: 1px solid var(--line, #dce0e7);
        cursor: pointer;
    }

    .show-done-label input {
        width: 15px;
        height: 15px;
        accent-color: #22c55e;
        cursor: pointer;
    }

    .flash-ok {
        padding: 10px 14px;
        border-radius: 14px;
        margin-bottom: 14px;
        font-size: 14px;
        background: rgba(34, 197, 94, 0.14);
        border: 1px solid rgba(34, 197, 94, 0.35);
        color: #15803d;
    }

    .day-section {
        margin-bottom: 18px;
    }

    .day-title {
        font-size: 13px;
        font-weight: 600;
        color: var(--muted, #5b6577);
        margin: 0 0 10px 4px;
    }

    .ui-card {
        background: var(--surface, #ffffff);
        border: 1px solid var(--line, #dce0e7);
        border-radius: 26px;
        padding: 18px;
        margin-bottom: 14px;
        box-shadow: 0 10px 26px rgba(15, 23, 42, 0.06);
    }

    @media (prefers-color-scheme: dark) {
        .ui-card {
            background: #090b0f;
            border-color: rgba(255, 255, 255, 0.09);
            box-shadow: 0 14px 30px rgba(0, 0, 0, 0.55);
        }
    }

    .ui-card-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
    }

    .ui-card-title {
        font-size: 17px;
        font-weight: 600;
        line-height: 1.3;
        margin: 0;
        word-break: break-word;
    }

    .ui-card[data-status="done"] .ui-card-title {
        text-decoration: line-through;
        opacity: 0.6;
    }

    .ui-card-desc {
        font-size: 14px;
        color: var(--muted, #5b6577);
        margin: 4px 0 0;
        word-break: break-word;
    }

    .ui-card-time {
        flex-shrink: 0;
        text-align: end;
        font-size: 12px;
        color: var(--muted, #5b6577);
    }

    .ui-badge {
        display: inline-block;
        margin-top: 4px;
        padding: 2px 8px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 600;
        background: var(--seg, #e9ecf1);
        color: var(--muted, #5b6577);
    }

    .ui-badge.is-done {
        background: rgba(34, 197, 94, 0.16);
        color: #16a34a;
    }

    .ui-badge.is-overdue {
        background: rgba(179, 38, 30, 0.14);
        color: #b3261e;
    }

    .ui-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-top: 18px;
    }

    .ui-card-footer form {
        margin: 0;
    }

    .ui-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        height: 40px;
        padding: 0 15px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 600;
        line-height: 1;
        white-space: nowrap;
        cursor: pointer;
        border: 0;
        transition: transform 0.15s ease, box-shadow 0.2s ease;
    }

    .ui-pill:active {
        transform: scale(0.97);
    }

    .ui-pill-remind {
        background: #ffffff;
        color: #172033;
        border: 1px solid #d5dae3;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06);
    }

    @media (prefers-color-scheme: dark) {
        .ui-pill-remind {
            background: #15181e;
            color: #eef2f7;
            border-color: rgba(255, 255, 255, 0.14);
        }
    }

    .ui-pill-done {
        background: linear-gradient(180deg, #35d45b 0%, #1db845 100%);
        color: #ffffff;
        box-shadow: 0 0 18px rgba(34, 197, 94, 0.45), 0 5px 12px rgba(21, 128, 61, 0.28);
    }

    .ui-pill-done:disabled {
        opacity: 0.85;
        cursor: default;
    }

    .ui-empty {
        text-align: center;
        padding: 40px 16px;
        color: var(--muted, #5b6577);
    }

    .ui-fab {
        position: fixed;
        inset-inline-end: 18px;
        bottom: calc(var(--tab-h, 58px) + var(--sab, 0px) + 16px);
        width: 54px;
        height: 54px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        line-height: 1;
        color: #ffffff;
        background: linear-gradient(180deg, #35d45b 0%, #1db845 100%);
        box-shadow: 0 0 18px rgba(34, 197, 94, 0.45);
        text-decoration: none;
        z-index: 9;
    }
</style>