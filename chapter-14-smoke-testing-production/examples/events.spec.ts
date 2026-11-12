import { test, expect } from '@playwright/test';

test('the event search shows results', {
  tag: '@smoke',
}, async ({ page }) => {
  await page.goto('/events/search');

  await page.getByRole('button', {
    name: 'Search & Compare Events',
  }).click();

  await expect(
    page.locator('#search-results'),
  ).toBeVisible();
  await expect(
    page.locator('#search-filters'),
  ).toBeVisible();
  await expect(page.locator('.pagination')).toBeVisible();
  await expect(
    page.locator('#search-result-container'),
  ).toBeVisible();
});
