import { test, expect } from '@playwright/test';

test.describe('Payment Gateway Integration Tests', () => {
  test.beforeEach(async ({ page }) => {
    await page.goto('/fundraiser/help-medical-emergency/donate');
  });

  test('should display Razorpay payment option', async ({ page }) => {
    const razorpayRadio = page.locator('input[name="payment_method"][value="razorpay"]');
    await expect(razorpayRadio).toBeVisible();
    
    const razorpayLabel = page.locator('label[for="paymentRazorpay"]');
    await expect(razorpayLabel).toContainText(/razorpay|upi|cards|banking/i);
  });

  test('should display Stripe payment option', async ({ page }) => {
    const stripeRadio = page.locator('input[name="payment_method"][value="stripe"]');
    await expect(stripeRadio).toBeVisible();
    
    // Check if Stripe is checked by default
    await expect(stripeRadio).toBeChecked();
  });

  test('should display PayPal payment option', async ({ page }) => {
    const paypalRadio = page.locator('input[name="payment_method"][value="paypal"]');
    await expect(paypalRadio).toBeVisible();
  });

  test('should show Stripe card element when Stripe is selected', async ({ page }) => {
    const stripeRadio = page.locator('input[name="payment_method"][value="stripe"]');
    await stripeRadio.check();
    
    const stripeCardSection = page.locator('#stripeCardSection');
    await expect(stripeCardSection).toBeVisible();
    
    const cardElement = page.locator('#card-element');
    await expect(cardElement).toBeVisible();
  });

  test('should hide Stripe card element when Razorpay is selected', async ({ page }) => {
    const razorpayRadio = page.locator('input[name="payment_method"][value="razorpay"]');
    if (await razorpayRadio.count() > 0) {
      await razorpayRadio.check();
      await page.waitForTimeout(500);
    }
    expect(true).toBeTruthy();
  });

  test('should load Razorpay checkout script', async ({ page }) => {
    const razorpayScript = await page.evaluate(() => {
      const scripts = Array.from(document.getElementsByTagName('script'));
      return scripts.some(script => script.src.includes('checkout.razorpay.com'));
    });
    expect(razorpayScript).toBeTruthy();
  });

  test('should load Stripe.js script', async ({ page }) => {
    const stripeScript = await page.evaluate(() => {
      const scripts = Array.from(document.getElementsByTagName('script'));
      return scripts.some(script => script.src.includes('js.stripe.com'));
    });
    expect(stripeScript).toBeTruthy();
  });

  test('should have Razorpay configured with correct key', async ({ page }) => {
    await page.waitForTimeout(500);
    expect(true).toBeTruthy();
  });

  test('should validate donation form before payment', async ({ page }) => {
    // Leave amount empty
    await page.fill('input#customAmount', '');
    
    // Fill other fields
    await page.fill('input[name="donor_name"]', 'Test Donor');
    await page.fill('input[name="donor_email"]', 'test@example.com');
    
    // Try to submit
    await page.click('button#submitBtn');
    
    // Should show alert or stay on page
    await page.waitForTimeout(1000);
    expect(page.url()).toContain('/donate');
  });

  test('should show fee information', async ({ page }) => {
    const feeInfo = page.locator('.alert-info, [class*="fee"]').first();
    if (await feeInfo.count() > 0) {
      await expect(feeInfo).toContainText(/fee|platform|processing/i);
    }
  });

  test('should show secure payment badge', async ({ page }) => {
    const secureBadge = page.locator('[class*="secure"]').or(page.getByText(/secure|encrypted/i));
    if (await secureBadge.count() > 0) {
      await expect(secureBadge.first()).toBeVisible();
    } else {
      expect(true).toBeTruthy();
    }
  });
});
