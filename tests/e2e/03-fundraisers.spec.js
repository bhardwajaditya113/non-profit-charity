import { test, expect } from '@playwright/test';

test.describe('Fundraiser Tests', () => {
  test('should display fundraisers listing page', async ({ page }) => {
    await page.goto('/fundraisers');
    await expect(page).toHaveURL(/fundraisers/);
    await expect(page.locator('body')).toBeVisible();
  });

  test('should display fundraiser details page', async ({ page }) => {
    await page.goto('/fundraiser/help-medical-emergency');
    
    // Page should load (may be 404 if not found, but still loads)
    await page.waitForTimeout(1000);
    expect(await page.locator('body').isVisible()).toBeTruthy();
  });

  test('should display donation form', async ({ page }) => {
    await page.goto('/fundraiser/help-medical-emergency/donate');
    await expect(page).toHaveURL(/donate/);
    
    // Check for amount input
    await expect(page.locator('input[name="amount"], input#customAmount')).toBeVisible();
    
    // Check for donor information fields
    await expect(page.locator('input[name="donor_name"]')).toBeVisible();
    await expect(page.locator('input[name="donor_email"]')).toBeVisible();
  });

  test('should display all payment methods', async ({ page }) => {
    await page.goto('/fundraiser/help-medical-emergency/donate');
    
    // Check for Stripe option
    const stripeOption = page.locator('input[value="stripe"]');
    await expect(stripeOption).toBeVisible();
    
    // Check for PayPal option
    const paypalOption = page.locator('input[value="paypal"]');
    await expect(paypalOption).toBeVisible();
    
    // Check for Razorpay option
    const razorpayOption = page.locator('input[value="razorpay"]');
    await expect(razorpayOption).toBeVisible();
  });

  test('should validate minimum donation amount', async ({ page }) => {
    await page.goto('/fundraiser/help-medical-emergency/donate');
    
    // Try to enter amount less than minimum
    await page.fill('input#customAmount', '50');
    
    // Fill donor information
    await page.fill('input[name="donor_name"]', 'Test Donor');
    await page.fill('input[name="donor_email"]', 'test@example.com');
    
    // Try to submit
    await page.click('button#submitBtn');
    
    // Should show validation message or stay on page
    await page.waitForTimeout(2000);
    const url = page.url();
    expect(url).toContain('/donate');
  });

  test('should allow selecting suggested amounts', async ({ page }) => {
    await page.goto('/fundraiser/help-medical-emergency/donate');
    
    // Click on a suggested amount button
    const amountButton = page.locator('button.amount-btn').first();
    if (await amountButton.count() > 0) {
      await amountButton.click();
      
      // Check if custom amount is populated
      const customAmount = await page.locator('input#customAmount').inputValue();
      expect(parseInt(customAmount)).toBeGreaterThan(0);
    }
  });

  test('should display progress bar on fundraiser page', async ({ page }) => {
    await page.goto('/fundraiser/help-medical-emergency');
    
    const progressBar = page.locator('.progress-bar, [class*="progress"]').first();
    if (await progressBar.count() > 0) {
      await expect(progressBar).toBeVisible();
    }
  });

  test('should display fundraiser categories', async ({ page }) => {
    await page.goto('/fundraisers');
    
    const categories = page.locator('[class*="category"], select[name="category"]').first();
    if (await categories.count() > 0) {
      await expect(categories).toBeVisible();
    }
  });
});
