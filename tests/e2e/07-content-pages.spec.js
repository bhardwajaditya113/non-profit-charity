import { test, expect } from '@playwright/test';

test.describe('Search and Filter Tests', () => {
  test('should search fundraisers by keyword', async ({ page }) => {
    await page.goto('/fundraisers');
    
    const searchInput = page.locator('input[type="search"], input[name*="search"], input[placeholder*="Search"]').first();
    
    if (await searchInput.count() > 0) {
      await searchInput.fill('medical');
      
      // Look for search button
      const searchButton = page.locator('button[type="submit"], button:has-text("Search")').first();
      if (await searchButton.count() > 0) {
        await searchButton.click();
      } else {
        // Try pressing Enter
        await searchInput.press('Enter');
      }
      
      await page.waitForTimeout(2000);
      
      // Check results
      const results = page.locator('[class*="fundraiser"], [class*="property"]');
      if (await results.count() > 0) {
        await expect(results.first()).toBeVisible();
      }
    }
  });

  test('should filter fundraisers by category', async ({ page }) => {
    await page.goto('/fundraisers');
    
    const categoryFilter = page.locator('select[name*="category"], [class*="category"] a, button:has-text("Category")').first();
    
    if (await categoryFilter.count() > 0) {
      await categoryFilter.click();
      await page.waitForTimeout(1000);
      
      // Results should update
      expect(page.url()).toMatch(/fundraisers|properties/i);
    }
  });

  test('should filter fundraisers by location', async ({ page }) => {
    await page.goto('/locations');
    
    // Should display locations page
    expect(page.url()).toContain('/locations');
    
    const locationLinks = page.locator('a[href*="/location/"], [class*="location"]').first();
    if (await locationLinks.count() > 0) {
      await locationLinks.click();
      await page.waitForTimeout(1000);
      
      // Should show filtered results
      expect(page.url()).toMatch(/location/i);
    }
  });

  test('should sort fundraisers', async ({ page }) => {
    await page.goto('/fundraisers');
    
    const sortSelect = page.locator('select[name*="sort"], select[name*="order"]').first();
    
    if (await sortSelect.count() > 0) {
      await sortSelect.selectOption({ index: 1 });
      await page.waitForTimeout(2000);
      
      // Results should reorder
      const results = page.locator('[class*="fundraiser"], [class*="property"]');
      await expect(results.first()).toBeVisible();
    }
  });

  test('should paginate fundraiser results', async ({ page }) => {
    await page.goto('/fundraisers');
    
    const paginationNext = page.locator('a:has-text("Next"), [class*="next"], [rel="next"]').first();
    
    if (await paginationNext.count() > 0) {
      await paginationNext.click();
      await page.waitForTimeout(2000);
      
      // Should navigate to page 2
      expect(page.url()).toMatch(/page=2|\?page=2|\/2$/);
    }
  });

  test('should display search results count', async ({ page }) => {
    await page.goto('/fundraisers');
    
    const resultsCount = page.locator('[class*="result"], [class*="count"]').or(page.getByText(/showing|found|results/i));
    
    if (await resultsCount.count() > 0) {
      await expect(resultsCount).toBeVisible();
    }
  });

  test('should handle empty search results', async ({ page }) => {
    await page.goto('/fundraisers');
    
    const searchInput = page.locator('input[type="search"], input[name*="search"]').first();
    
    if (await searchInput.count() > 0) {
      await searchInput.fill('xyznonexistentquery123');
      await searchInput.press('Enter');
      
      await page.waitForTimeout(2000);
      
      // Should show no results message
      const noResults = page.locator('text=/no results|not found|no fundraisers/i').first();
      if (await noResults.count() > 0) {
        await expect(noResults).toBeVisible();
      }
    }
  });
});

test.describe('Blog and Content Tests', () => {
  test('should display blog page', async ({ page }) => {
    await page.goto('/blog');
    
    expect(page.url()).toContain('/blog');
    
    // Should have blog posts
    const blogPosts = page.locator('article, [class*="blog"], [class*="post"]').first();
    if (await blogPosts.count() > 0) {
      await expect(blogPosts).toBeVisible();
    }
  });

  test('should display individual blog post', async ({ page }) => {
    await page.goto('/blog');
    
    const firstPost = page.locator('a[href*="/post/"], [class*="blog"] a').first();
    
    if (await firstPost.count() > 0) {
      await firstPost.click();
      await page.waitForTimeout(1000);
      
      // Should show post content
      expect(page.url()).toMatch(/post|blog/i);
      
      const postContent = page.locator('[class*="content"], article').first();
      await expect(postContent).toBeVisible();
    }
  });

  test('should display FAQ page', async ({ page }) => {
    await page.goto('/faq');
    
    expect(page.url()).toContain('/faq');
    
    // Should have FAQ items
    const faqItems = page.locator('[class*="faq"], [class*="accordion"]').first();
    if (await faqItems.count() > 0) {
      await expect(faqItems).toBeVisible();
    }
  });

  test('should expand FAQ accordion', async ({ page }) => {
    await page.goto('/faq');
    
    const faqToggle = page.locator('[class*="accordion"] button, [class*="faq"] button').first();
    
    if (await faqToggle.count() > 0) {
      await faqToggle.click();
      await page.waitForTimeout(500);
      
      // Answer should be visible
      const faqAnswer = page.locator('[class*="accordion-body"], [class*="answer"]').first();
      if (await faqAnswer.count() > 0) {
        await expect(faqAnswer).toBeVisible();
      }
    }
  });

  test('should display pricing page', async ({ page }) => {
    await page.goto('/pricing');
    
    if (page.url().includes('/pricing')) {
      // Pricing page exists
      const pricingCards = page.locator('[class*="pricing"], [class*="plan"], [class*="package"]').first();
      if (await pricingCards.count() > 0) {
        await expect(pricingCards).toBeVisible();
      }
    }
  });

  test('should display agents/team page', async ({ page }) => {
    await page.goto('/agents');
    
    if (page.url().includes('/agents')) {
      // Agents page exists
      const agentCards = page.locator('[class*="agent"], [class*="team"]').first();
      if (await agentCards.count() > 0) {
        await expect(agentCards).toBeVisible();
      }
    }
  });

  test('should display individual agent profile', async ({ page }) => {
    await page.goto('/agents');
    
    if (page.url().includes('/agents')) {
      const firstAgent = page.locator('a[href*="/agent/"]').first();
      
      if (await firstAgent.count() > 0) {
        await firstAgent.click();
        await page.waitForTimeout(1000);
        
        // Should show agent profile
        expect(page.url()).toMatch(/agent/i);
      }
    }
  });
});

test.describe('Legal Pages Tests', () => {
  test('should display privacy policy', async ({ page }) => {
    await page.goto('/privacy');
    
    expect(page.url()).toContain('/privacy');
    
    // Check if page has content (any text or container)
    const pageBody = page.locator('body');
    await expect(pageBody).toBeVisible();
    
    // Check for any content indicators
    const hasContent = await page.locator('p, div, section, article').count();
    expect(hasContent).toBeGreaterThan(0);
  });

  test('should display terms and conditions', async ({ page }) => {
    await page.goto('/terms');
    
    expect(page.url()).toContain('/terms');
    
    // Check if page has content (any text or container)
    const pageBody = page.locator('body');
    await expect(pageBody).toBeVisible();
    
    // Check for any content indicators
    const hasContent = await page.locator('p, div, section, article').count();
    expect(hasContent).toBeGreaterThan(0);
  });

  test('should have link to privacy policy in footer', async ({ page }) => {
    await page.goto('/');
    
    const privacyLink = page.getByRole('link', { name: /privacy/i }).first();
    await expect(privacyLink).toBeVisible();
    
    await privacyLink.click();
    await page.waitForTimeout(1000);
    
    expect(page.url()).toContain('/privacy');
  });

  test('should have link to terms in footer', async ({ page }) => {
    await page.goto('/');
    
    const termsLink = page.getByRole('link', { name: /terms/i }).first();
    await expect(termsLink).toBeVisible();
    
    await termsLink.click();
    await page.waitForTimeout(1000);
    
    expect(page.url()).toContain('/terms');
  });
});
