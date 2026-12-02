<?php
/**
 * Skill Matchmaking Interface (Presentation Layer)
 * Skill Swap Marketplace
 */

define('APP_INIT', true);
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

require_auth();

$pageTitle = 'Skill Matchmaker - Reciprocal Exchanges - Skill Swap';
$pageCss = 'availability.css';
$pageScript = 'matches.js';
include __DIR__ . '/includes/header.php';
?>

<div class="matches-page-container">
    <div class="matches-header">
        <span class="badge-pill bg-primary" style="margin-bottom: 0.75rem; display: inline-block;">Matching Algorithm</span>
        <h1 class="matches-title">Skill Compatibility Engine</h1>
        <p class="matches-desc">
            We analyze your offered skills and wanted learning wishlist to discover peers where both parties benefit equally.
        </p>
        <p style="margin-top: 0.65rem; font-size: 0.85rem;">
            <a href="availability.php" class="btn-link">Manage your weekly availability &rarr;</a>
        </p>

        <!-- Live Match Filter Search Bar -->
        <div style="max-width: 480px; margin: 1.5rem auto 0; position: relative;">
            <input type="text" id="match-search-input" class="form-input" placeholder="Filter matches by name, skill, or location..." style="padding-left: 2.5rem; border-radius: var(--radius-full);">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-muted);"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
        </div>
    </div>

    <!-- Section 1: Strong Reciprocal Matches -->
    <div class="match-category-block">
        <div class="match-category-title-row">
            <div>
                <h2 style="font-size: 1.5rem; display: flex; align-items: center; gap: 0.65rem;">
                    <span>✨ Two-Way Reciprocal Matches</span>
                    <span class="badge-pill" style="background: var(--gradient-brand); color: #ffffff;" id="two-way-count">0</span>
                </h2>
                <p style="font-size: 0.88rem; color: var(--text-secondary); margin-top: 2px;">
                    Users who offer skills you want to learn AND want to learn skills you offer. High swap success rate!
                </p>
            </div>
        </div>

        <div class="matches-grid" id="two-way-matches-grid">
            <div class="skeleton-card col-span-full" style="height: 180px;"></div>
        </div>
    </div>

    <!-- Section 2: One-Way Matches -->
    <div class="match-category-block" style="margin-top: 3.5rem;">
        <div class="match-category-title-row">
            <div>
                <h2 style="font-size: 1.35rem; display: flex; align-items: center; gap: 0.65rem;">
                    <span>💡 Mentors & One-Way Opportunities</span>
                    <span class="badge-pill" style="background: var(--bg-surface-elevated); color: var(--text-secondary);" id="one-way-count">0</span>
                </h2>
                <p style="font-size: 0.88rem; color: var(--text-secondary); margin-top: 2px;">
                    Members who offer skills on your wishlist. You can propose teaching them one of your skills or explore options.
                </p>
            </div>
        </div>

        <div class="matches-grid" id="one-way-matches-grid">
            <!-- Dynamically populated -->
        </div>
    </div>
</div>

<style>
.matches-page-container {
    max-width: 1280px;
    margin: 2.5rem auto;
    padding: 0 1.5rem;
}

.matches-header {
    background: var(--bg-surface);
    border: 1px solid var(--border-color);
    border-radius: var(--radius-xl);
    padding: 2.5rem;
    margin-bottom: 2.5rem;
    text-align: center;
}

.matches-title {
    font-size: 2.25rem;
    margin-bottom: 0.5rem;
}

.matches-desc {
    color: var(--text-secondary);
    font-size: 1.05rem;
    max-width: 650px;
    margin: 0 auto;
}

.match-category-title-row {
    margin-bottom: 1.5rem;
}

.matches-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(min(100%, 340px), 1fr));
    gap: 1.75rem;
}

/* Schedule Compatibility Badges on Match Cards */
.match-compat-row {
    display: flex;
    flex-direction: column;
    gap: 0.45rem;
    padding: 0.7rem 0.9rem;
    margin-bottom: 1rem;
    border-radius: var(--radius-md);
    background: var(--bg-surface-elevated);
    border: 1px solid var(--border-color);
}

.match-compat-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.compat-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    font-size: 0.8rem;
    font-weight: 700;
}

.compat-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    flex-shrink: 0;
}

.compat-badge.is-compatible {
    color: #34d399;
}

.compat-badge.is-compatible .compat-dot {
    background: #10b981;
}

.compat-badge.no-common {
    color: var(--text-muted);
}

.compat-badge.no-common .compat-dot {
    background: #64748b;
}

.compat-overlap-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 0.35rem;
}

.compat-overlap-chip {
    font-size: 0.74rem;
    font-weight: 500;
    color: var(--text-secondary);
    background: var(--bg-surface);
    border: 1px solid var(--border-color);
    border-radius: var(--radius-sm);
    padding: 2px 7px;
}

html[data-theme="light"] .compat-badge.is-compatible {
    color: #047857;
}

@media (max-width: 768px) {
    .matches-header { padding: 1.5rem; }
    .matches-grid { grid-template-columns: 1fr; }
}
</style>

<?php include __DIR__ . '/includes/footer.php'; ?>
