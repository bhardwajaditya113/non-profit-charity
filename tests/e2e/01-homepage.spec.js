import { test, expect } from '@playwright/test';

test.describe('Homepage Tests', () => {
  test('should load homepage successfully', async ({ page }) => {
    await page.goto('/');
    await expect(page).toHaveTitle(/Charity|Home/i);
    await expect(page.locator('body')).toBeVisible();
  });

  test('should display navigation menu', async ({ page }) => {
    await page.goto('/');
    const hasNav = await page.locator('nav, header, [class*="menu"]').count() > 0;
    expect(hasNav).toBeTruthy();
  });

  test('should navigate to fundraisers page', async ({ page }) => {
    await page.goto('/');
    const fundraisersLink = page.getByRole('link', { name: /fundraisers/i }).first();
    if (await fundraisersLink.isVisible()) {
      await fundraisersLink.click();
      await expect(page).toHaveURL(/fundraisers/);
    }
  });

  test('should display footer', async ({ page }) => {
    await page.goto('/');
    await page.evaluate(() => window.scrollTo(0, document.body.scrollHeight));
    const footer = page.locator('footer').or(page.locator('.footer'));
    await expect(footer.first()).toBeVisible();
  });

  test('should have working search if present', async ({ page }) => {
    await page.goto('/');
    const searchInput = page.locator('input[type="search"], input[name="search"]').first();
    if (await searchInput.count() > 0) {
      await expect(searchInput).toBeVisible();
    }
  });
});
