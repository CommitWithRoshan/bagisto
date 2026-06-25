# Instructions

- Following Playwright test failed.
- Explain why, be concise, respect Playwright best practices.
- Provide a snippet of code with the fix, if possible.

# Test info

- Name: tests/e2e-pw/tests/home.spec.ts >> Newsletter subscription >> should not allow customer to subscribe to newsletter again
- Location: tests/e2e-pw/tests/home.spec.ts:58:5

# Error details

```
Error: page.goto: Protocol error (Page.navigate): Cannot navigate to invalid URL
Call log:
  - navigating to "admin/customers", waiting until "load"

```

# Test source

```ts
  1  | import { test, expect } from "../setup";
  2  | import { loginAsCustomer } from "../utils/customer";
  3  |
  4  | /**
  5  |  * Common helper for newsletter subscription
  6  |  */
  7  | async function subscribeToNewsletter(
  8  |     page,
  9  |     email: string,
  10 |     expectedMessage: string
  11 | ) {
  12 |     await page.goto("");
  13 |
  14 |     await page.getByRole("textbox", { name: "Email" }).fill(email);
  15 |
  16 |     await page.getByRole("button", { name: "Subscribe" }).click();
  17 |
  18 |     await expect(
  19 |         page.getByRole("paragraph").filter({
  20 |             hasText: expectedMessage,
  21 |         })
  22 |     ).toBeVisible();
  23 | }
  24 |
  25 | test.describe("Newsletter subscription", () => {
  26 |     test("should allow guest to subscribe to newsletter successfully", async ({
  27 |         page,
  28 |     }) => {
  29 |         await subscribeToNewsletter(
  30 |             page,
  31 |             "guest@example.com",
  32 |             "You have successfully subscribed to our newsletter."
  33 |         );
  34 |     });
  35 |
  36 |     test("should not allow guest to subscribe to newsletter again", async ({
  37 |         page,
  38 |     }) => {
  39 |         await subscribeToNewsletter(
  40 |             page,
  41 |             "guest@example.com",
  42 |             "You are already subscribed to our newsletter."
  43 |         );
  44 |     });
  45 |
  46 |     test("should allow customer to subscribe to newsletter", async ({
  47 |         page,
  48 |     }) => {
  49 |         await loginAsCustomer(page);
  50 |
  51 |         await subscribeToNewsletter(
  52 |             page,
  53 |             "customer1@example.com",
  54 |             "You have successfully subscribed to our newsletter."
  55 |         );
  56 |     });
  57 |
  58 |     test("should not allow customer to subscribe to newsletter again", async ({
  59 |         page,
  60 |     }) => {
  61 |         /**
  62 |          * Admin credentials.
  63 |          */
  64 |         const adminCredentials = {
  65 |             email: "admin@example.com",
  66 |             password: "admin123",
  67 |         };
> 68 |         await page.goto("admin/customers");
     |                    ^ Error: page.goto: Protocol error (Page.navigate): Cannot navigate to invalid URL
  69 |         await page.locator('input[name="email"]').fill(adminCredentials.email);
  70 |         await page
  71 |             .locator('input[name="password"]')
  72 |             .fill(adminCredentials.password);
  73 |         await page.press('input[name="password"]', "Enter");
  74 |
  75 |         await page.locator(".icon-login").first().click();
  76 |         await page.waitForLoadState("networkidle");
  77 |         await page.goto("");
  78 |         await subscribeToNewsletter(
  79 |             page,
  80 |             "customer1@example.com",
  81 |             "You are already subscribed to our newsletter."
  82 |         );
  83 |     });
  84 | });
  85 |
```