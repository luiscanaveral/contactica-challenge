import { test, expect } from '@playwright/test'



const addScreenshot = async (title, pageOrClip, testInfo) => {
    const screenshot = await pageOrClip.screenshot({ fullPage: false });
    await testInfo.attach(title, { body: screenshot, contentType: 'image/png' })
}


test.describe(`Dashboard UI tests`, {
    tag: ['@ui','@local'],
}, () => {
    test('Health check', async ({ page }, info) => {
        await page.goto('http://localhost:8082/')
        await page.waitForTimeout(5*1000);
        await addScreenshot('health', page, info)
    });
});