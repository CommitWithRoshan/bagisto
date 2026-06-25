# Instructions

- Following Playwright test failed.
- Explain why, be concise, respect Playwright best practices.
- Provide a snippet of code with the fix, if possible.

# Test info

- Name: tests/e2e-pw/tests/home.spec.ts >> Newsletter subscription >> should allow customer to subscribe to newsletter
- Location: tests/e2e-pw/tests/home.spec.ts:46:5

# Error details

```
Error: page.goto: Protocol error (Page.navigate): Cannot navigate to invalid URL
Call log:
  - navigating to "", waiting until "load"

```

# Test source

```ts
  1   | import { expect } from "../setup";
  2   | import {
  3   |     generateName,
  4   |     generateFirstName,
  5   |     generateLastName,
  6   |     generateEmail,
  7   |     generateDescription,
  8   | } from "./faker";
  9   |
  10  | export async function register(page) {
  11  |     const credentials = {
  12  |         firstName: generateFirstName(),
  13  |         lastName: generateLastName(),
  14  |         email: generateEmail(),
  15  |         password: "admin123",
  16  |     };
  17  |
> 18  |     await page.goto("");
      |                ^ Error: page.goto: Protocol error (Page.navigate): Cannot navigate to invalid URL
  19  |     await page.getByLabel("Profile").click();
  20  |     await page.getByRole("link", { name: "Sign Up" }).click();
  21  |     await page.waitForLoadState("networkidle");
  22  |     await page.getByPlaceholder("First Name").fill(credentials.firstName);
  23  |     await page.getByPlaceholder("Last Name").fill(credentials.lastName);
  24  |     await page.getByPlaceholder("email@example.com").fill(credentials.email);
  25  |     await page
  26  |         .getByPlaceholder("Password", { exact: true })
  27  |         .fill(credentials.password);
  28  |     await page.getByPlaceholder("Confirm Password").fill(credentials.password);
  29  |
  30  |     const agreementLocator = page.locator("#agreement").nth(1);
  31  |
  32  |     const isVisible = await agreementLocator.isVisible();
  33  |
  34  |     if (isVisible) {
  35  |         await page.getByText("I agree with this statement.").click();
  36  |     }
  37  |
  38  |     await page
  39  |         .locator("#main form div")
  40  |         .filter({ hasText: "Subscribe to newsletter" })
  41  |         .locator("label")
  42  |         .first()
  43  |         .click();
  44  |     await page.getByRole("button", { name: "Register" }).click();
  45  |
  46  |     await expect(page.locator("body")).toContainText(
  47  |         "Account created successfully"
  48  |     );
  49  |
  50  |     return credentials;
  51  | }
  52  |
  53  | export async function loginAsCustomer(page) {
  54  |     const credentials = await register(page);
  55  |
  56  |     await page.goto("");
  57  |     await page.getByLabel("Profile").click();
  58  |     await page.getByRole("link", { name: "Sign In" }).click();
  59  |     await page.waitForLoadState("networkidle");
  60  |     await page.getByPlaceholder("email@example.com").fill(credentials.email);
  61  |     await page.getByPlaceholder("email@example.com").press("Tab");
  62  |     await page.getByPlaceholder("Password").fill(credentials.password);
  63  |     const agreementLocator = page.locator("#agreement").nth(1);
  64  |     const isVisible = await agreementLocator.isVisible();
  65  |     if (isVisible) {
  66  |         await page.getByText("I agree with this statement.").click();
  67  |     }
  68  |     await page.getByRole("button", { name: "Sign In" }).click();
  69  |
  70  |     return credentials;
  71  | }
  72  |
  73  | export async function addAddress(page) {
  74  |     await page.getByLabel("Profile").click();
  75  |     await page.getByRole("link", { name: "Profile" }).click();
  76  |     await page.getByRole("link", { name: "Address" }).click();
  77  |     await page.getByRole("link", { name: "Add Address" }).click();
  78  |     await page.waitForLoadState("networkidle");
  79  |     await page.getByPlaceholder("Company Name").click();
  80  |     await page.getByPlaceholder("Company Name").fill(generateName());
  81  |     await page.getByPlaceholder("Company Name").press("Tab");
  82  |     await page.getByPlaceholder("First Name").fill(generateFirstName());
  83  |     await page.getByPlaceholder("First Name").press("Tab");
  84  |     await page.getByPlaceholder("Last Name").fill(generateLastName());
  85  |     await page.getByPlaceholder("Last Name").press("Tab");
  86  |     await page
  87  |         .getByPlaceholder("Email", { exact: true })
  88  |         .fill("test@example.com");
  89  |     await page.getByPlaceholder("Email", { exact: true }).press("Tab");
  90  |     await page.getByPlaceholder("Vat ID").press("Tab");
  91  |     await page.getByPlaceholder("Street Address").fill("Demo");
  92  |     await page.getByPlaceholder("Street Address").press("Tab");
  93  |     await page.getByLabel("Country").selectOption("DZ");
  94  |     await page.getByPlaceholder("State").click();
  95  |     await page.getByPlaceholder("State").fill("any");
  96  |     await page.getByPlaceholder("City").click();
  97  |     await page.getByPlaceholder("City").fill("any");
  98  |     await page.getByPlaceholder("Post Code").click();
  99  |     await page.getByPlaceholder("Post Code").fill("123456");
  100 |     await page.getByPlaceholder("Phone").click();
  101 |     await page.getByPlaceholder("Phone").fill("9876543210");
  102 |     await page
  103 |         .locator("#main form div")
  104 |         .filter({ hasText: "Set as Default" })
  105 |         .locator("label")
  106 |         .first()
  107 |         .click();
  108 |     await page
  109 |         .locator("#main form div")
  110 |         .filter({ hasText: "Set as Default" })
  111 |         .locator("label")
  112 |         .first()
  113 |         .click();
  114 |     await page.getByRole("button", { name: "Save" }).click();
  115 |
  116 |     await expect(
  117 |         page.getByText("Address have been successfully added.").first()
  118 |     ).toBeVisible();
```