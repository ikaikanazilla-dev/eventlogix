import { chromium } from 'playwright-core';
import fs from 'node:fs';
import path from 'node:path';

const BASE_URL = process.env.QA_BASE_URL || 'http://127.0.0.1:8765';
const ALL_12_VIEWPORTS = [320, 360, 375, 390, 430, 768, 820, 1024, 1280, 1366, 1440, 1920];
const CRUD_VIEWPORTS = [320, 375, 768, 1280, 1440];
const SCREENSHOT_DIR = path.resolve('docs/qa-screenshots');

fs.mkdirSync(SCREENSHOT_DIR, { recursive: true });

const ROLES = [
    {
        name: 'admin_gudang',
        email: 'admin@eventlogix.com',
        password: 'password',
        dashboard: '/admin-gudang/dashboard',
        pages: [
            { path: '/admin-gudang/dashboard', slug: 'dashboard-admin-gudang', fullViewports: true },
            { path: '/inventory', slug: 'inventory-index' },
            { path: '/inventory/create', slug: 'inventory-create' },
            { path: '/inventory/1', slug: 'inventory-show' },
            { path: '/inventory/1/edit', slug: 'inventory-edit' },
            { path: '/admin-gudang/categories', slug: 'categories-index' },
            { path: '/admin-gudang/categories/create', slug: 'categories-create' },
            { path: '/admin-gudang/categories/1/edit', slug: 'categories-edit' },
            { path: '/events', slug: 'events-index' },
            { path: '/events/create', slug: 'events-create' },
            { path: '/events/1', slug: 'events-show' },
            { path: '/events/1/edit', slug: 'events-edit' },
            { path: '/logistics', slug: 'logistics-index' },
            { path: '/logistics/create', slug: 'logistics-create' },
            { path: '/logistics/1', slug: 'logistics-show' },
            { path: '/borrowings', slug: 'borrowings-index' },
            { path: '/borrowings/1', slug: 'borrowings-show' },
            { path: '/distributions', slug: 'distributions-index' },
            { path: '/distributions/create', slug: 'distributions-create' },
            { path: '/distributions/1', slug: 'distributions-show' },
            { path: '/distributions/1/surat-jalan', slug: 'surat-jalan' },
            { path: '/conditions', slug: 'conditions-index' },
            { path: '/reports', slug: 'reports-index' },
            { path: '/activity-logs', slug: 'activity-logs-index' },
            { path: '/admin-gudang/users', slug: 'users-index' },
            { path: '/admin-gudang/users/create', slug: 'users-create' },
            { path: '/admin-gudang/users/1/edit', slug: 'users-edit' },
            { path: '/notifications', slug: 'notifications-index' },
            { path: '/profile', slug: 'profile-edit' },
        ],
    },
    {
        name: 'koordinator_event',
        email: 'koordinator@eventlogix.com',
        password: 'password',
        dashboard: '/koordinator-event/dashboard',
        pages: [
            { path: '/koordinator-event/dashboard', slug: 'dashboard-koordinator', fullViewports: true },
            { path: '/events', slug: 'koordinator-events' },
            { path: '/logistics', slug: 'koordinator-logistics' },
            { path: '/logistics/create', slug: 'koordinator-logistics-create' },
        ],
    },
    {
        name: 'petugas_lapangan',
        email: 'petugas@eventlogix.com',
        password: 'password',
        dashboard: '/petugas-lapangan/dashboard',
        pages: [
            { path: '/petugas-lapangan/dashboard', slug: 'dashboard-petugas', fullViewports: true },
            { path: '/distributions', slug: 'petugas-distributions' },
            { path: '/distributions/1', slug: 'petugas-distribution-show' },
            { path: '/conditions', slug: 'petugas-conditions' },
        ],
    },
    {
        name: 'manajer',
        email: 'manajer@eventlogix.com',
        password: 'password',
        dashboard: '/manajer/dashboard',
        pages: [
            { path: '/manajer/dashboard', slug: 'dashboard-manajer', fullViewports: true },
            { path: '/reports', slug: 'manajer-reports' },
            { path: '/activity-logs', slug: 'manajer-activity-logs' },
        ],
    },
];

const results = {
    passed: 0,
    failed: 0,
    pagesTested: new Set(),
    screenshots: [],
    issues: [],
};

function recordPass() {
    results.passed++;
}

function recordIssue(category, detail) {
    results.failed++;
    results.issues.push({ category, detail });
    console.error(`[FAIL] ${category}: ${detail}`);
}

async function auditLayout(page, label, width) {
    const metrics = await page.evaluate(() => {
        const doc = document.documentElement;
        const vw = window.innerWidth;
        const overflowX = doc.scrollWidth > vw;

        const brokenImages = Array.from(document.querySelectorAll('img'))
            .filter((img) => img.offsetParent !== null)
            .filter((img) => !img.complete || img.naturalWidth === 0)
            .map((img) => img.src);

        // Check form controls outside horizontally-scrollable table cells do not exceed viewport width
        const overflowingControls = [];
        for (const el of document.querySelectorAll('input, select, textarea, button[type="submit"]')) {
            if (el.offsetParent === null) continue;
            if (el.closest('.overflow-x-auto') && el.closest('td')) continue;
            const rect = el.getBoundingClientRect();
            if (rect.width > 0 && (rect.right > vw + 2 || rect.left < -2)) {
                overflowingControls.push(`${el.tagName.toLowerCase()}[name="${el.name || ''}"] right=${Math.round(rect.right)} vw=${vw}`);
            }
        }

        // Check tables are wrapped properly and don't push the viewport
        const unwrappedTables = [];
        for (const tbl of document.querySelectorAll('table')) {
            if (tbl.offsetParent === null) continue;
            const rect = tbl.getBoundingClientRect();
            const parent = tbl.parentElement;
            const parentStyle = parent ? getComputedStyle(parent) : null;
            const hasScrollWrapper = parent && (parentStyle.overflowX === 'auto' || parentStyle.overflowX === 'scroll');
            if (rect.width > vw && !hasScrollWrapper) {
                unwrappedTables.push(`table width=${Math.round(rect.width)} > vw=${vw} without overflow-x-auto`);
            }
        }

        return {
            scrollWidth: doc.scrollWidth,
            vw,
            overflowX,
            brokenImages,
            overflowingControls,
            unwrappedTables,
        };
    });

    if (metrics.overflowX) {
        recordIssue('OVERFLOW', `${label} @ ${width}px (scrollWidth=${metrics.scrollWidth} > vw=${metrics.vw})`);
    } else {
        recordPass();
    }

    if (metrics.brokenImages.length > 0) {
        recordIssue('BROKEN_IMAGE', `${label} @ ${width}px: ${metrics.brokenImages.join(', ')}`);
    } else {
        recordPass();
    }

    if (metrics.overflowingControls.length > 0) {
        recordIssue('FORM_OVERFLOW', `${label} @ ${width}px: ${metrics.overflowingControls.join('; ')}`);
    } else {
        recordPass();
    }

    if (metrics.unwrappedTables.length > 0) {
        recordIssue('TABLE_UNWRAPPED', `${label} @ ${width}px: ${metrics.unwrappedTables.join('; ')}`);
    } else {
        recordPass();
    }
}

async function capture(page, filename) {
    const outPath = path.join(SCREENSHOT_DIR, filename);
    await page.screenshot({ path: outPath, fullPage: false });
    results.screenshots.push(`docs/qa-screenshots/${filename}`);
}

async function main() {
    const browser = await chromium.launch({
        executablePath: '/usr/bin/google-chrome',
        headless: true,
        args: ['--no-sandbox', '--disable-setuid-sandbox'],
    });

    try {
        // 1. Public pages across ALL 12 viewports
        const pubCtx = await browser.newContext();
        const pubPage = await pubCtx.newPage();
        const pubErrors = [];
        pubPage.on('pageerror', (e) => pubErrors.push(e.message));
        pubPage.on('response', (r) => {
            if (r.url().startsWith(BASE_URL) && r.status() >= 400) pubErrors.push(`${r.status()} ${r.url()}`);
        });

        for (const p of [
            { path: '/', slug: 'landing' },
            { path: '/login', slug: 'auth-login' },
            { path: '/forgot-password', slug: 'auth-forgot-password' },
        ]) {
            results.pagesTested.add(p.path);
            for (const w of ALL_12_VIEWPORTS) {
                await pubPage.setViewportSize({ width: w, height: 900 });
                await pubPage.goto(`${BASE_URL}${p.path}`, { waitUntil: 'networkidle', timeout: 25000 });
                await auditLayout(pubPage, p.path, w);
                if (w === 375 || w === 1280) {
                    await capture(pubPage, `${p.slug}-${w}px.png`);
                }
            }
        }
        if (pubErrors.length) recordIssue('PUBLIC_ERROR', pubErrors.join(' | '));
        await pubCtx.close();

        // 1b. Demo Access Click-to-Fill E2E Verification for all 4 roles
        const demoCtx = await browser.newContext({ viewport: { width: 1280, height: 900 } });
        const demoPage = await demoCtx.newPage();
        for (const role of ROLES) {
            await demoPage.goto(`${BASE_URL}/login`, { waitUntil: 'networkidle' });
            const btn = demoPage.locator(`button[data-demo-role="${role.name}"]`);
            if ((await btn.count()) === 0) {
                recordIssue('DEMO_ACCESS_MISSING', `Demo Access button missing for ${role.name}`);
                continue;
            }
            await btn.click();
            const filledEmail = await demoPage.inputValue('input[name="email"]');
            const filledPass = await demoPage.inputValue('input[name="password"]');
            if (filledEmail !== role.email || filledPass.length === 0) {
                recordIssue('DEMO_ACCESS_FILL', `${role.name} filled email="${filledEmail}" passLen=${filledPass.length}`);
                continue;
            }
            recordPass();

            await demoPage.click('button[type="submit"]');
            await demoPage.waitForLoadState('networkidle');
            if (!demoPage.url().includes(role.dashboard)) {
                recordIssue('DEMO_ACCESS_LOGIN', `${role.name} expected ${role.dashboard}, got ${demoPage.url()}`);
                continue;
            }
            recordPass();

            // Logout cleanly via profile dropdown
            await demoPage.locator('header button:has(iconify-icon[icon="lucide:chevron-down"])').click();
            await demoPage.locator('header button:has-text("Keluar")').click();
            await demoPage.waitForLoadState('networkidle');
        }
        await demoCtx.close();

        // 2. All 4 roles across their dashboards (12 viewports) & CRUD pages (5 viewports)
        for (const role of ROLES) {
            const ctx = await browser.newContext({ viewport: { width: 1280, height: 900 } });
            const page = await ctx.newPage();
            const errs = [];
            page.on('pageerror', (e) => errs.push(`${page.url()}: ${e.message}`));
            page.on('response', (r) => {
                if (r.url().startsWith(BASE_URL) && r.status() >= 400) errs.push(`${r.status()} ${r.url()}`);
            });

            await page.goto(`${BASE_URL}/login`, { waitUntil: 'networkidle' });
            await page.fill('input[name="email"]', role.email);
            await page.fill('input[name="password"]', role.password);
            await page.click('button[type="submit"]');
            await page.waitForLoadState('networkidle');

            if (!page.url().includes(role.dashboard)) {
                recordIssue('LOGIN_REDIRECT', `${role.name} landed on ${page.url()}`);
            } else {
                recordPass();
            }

            for (const item of role.pages) {
                results.pagesTested.add(item.path);
                const viewports = item.fullViewports ? ALL_12_VIEWPORTS : CRUD_VIEWPORTS;
                for (const w of viewports) {
                    await page.setViewportSize({ width: w, height: 900 });
                    await page.goto(`${BASE_URL}${item.path}`, { waitUntil: 'networkidle', timeout: 25000 });
                    await auditLayout(page, `${role.name}:${item.path}`, w);
                    if (w === 375 || w === 1280) {
                        await capture(page, `${item.slug}-${w}px.png`);
                    }
                }
            }

            // Mobile drawer open & close test at 375px
            await page.setViewportSize({ width: 375, height: 900 });
            await page.goto(`${BASE_URL}${role.dashboard}`, { waitUntil: 'networkidle' });
            const menuBtn = page.locator('header button:has(iconify-icon[icon="lucide:menu"])');
            if (await menuBtn.count()) {
                await menuBtn.click();
                await page.waitForTimeout(450);
                const sidebarBox = await page.locator('aside').boundingBox();
                if (!sidebarBox || sidebarBox.x < -1) {
                    recordIssue('MOBILE_DRAWER', `${role.name} sidebar did not slide open at 375px (x=${sidebarBox?.x})`);
                } else {
                    recordPass();
                }
                await capture(page, `${role.name}-mobile-drawer-375px.png`);
                const closeBtn = page.locator('aside button:has(iconify-icon[icon="lucide:x"])');
                if (await closeBtn.count()) {
                    await closeBtn.click();
                    await page.waitForTimeout(250);
                }
            }

            if (errs.length) recordIssue('ROLE_ERROR', `${role.name}: ${errs.join(' | ')}`);
            await ctx.close();
        }
    } finally {
        await browser.close();
    }

    const summary = {
        pagesTestedCount: results.pagesTested.size,
        pagesTested: Array.from(results.pagesTested),
        viewportsTested: ALL_12_VIEWPORTS,
        screenshotsCount: results.screenshots.length,
        passed: results.passed,
        failed: results.failed,
        issues: results.issues,
    };

    console.log(JSON.stringify(summary, null, 2));
    if (results.failed > 0) process.exit(1);
}

main().catch((err) => {
    console.error(err);
    process.exit(1);
});
