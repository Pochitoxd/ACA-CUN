import { expect, test } from '@playwright/test';

const correo = process.env.DEMO_CORREO ?? 'demo@aca-cun.test';
const clave = process.env.DEMO_PASSWORD;

test('un visitante es enviado a iniciar sesión', async ({ page }) => {
    await page.goto('/equipos');

    await expect(page).toHaveURL(/\/login$/);
});

test('una persona registra, edita y elimina un equipo', async ({ page }) => {
    const serial = `E2E-${Date.now()}`;
    const fila = page.getByRole('row').filter({ hasText: serial });

    // Un script bloqueado por la política de seguridad no debe pasar inadvertido
    const errores = [];
    page.on('console', (m) => m.type() === 'error' && errores.push(m.text()));

    await page.goto('/login');
    await page.fill('#email', correo);
    await page.fill('#password', clave);
    await page.getByRole('button', { name: 'Log in' }).click();
    await expect(page).toHaveURL(/\/dashboard$/);

    // Datos incompletos: se queda en el formulario y explica el error
    await page.goto('/equipos/create');
    await page.fill('#ip', 'hola');
    await page.getByRole('button', { name: 'Guardar' }).click();
    await expect(page.getByText('La dirección IP no es válida.')).toBeVisible();

    await page.fill('#serial', serial);
    await page.fill('#marca', 'HP');
    await page.fill('#modelo', 'ProBook');
    await page.fill('#usuario', 'Ana');
    await page.fill('#ip', '192.168.1.50');
    await page.selectOption('#estado', 'Bodega');
    await page.getByRole('button', { name: 'Guardar' }).click();
    await expect(page.getByRole('status')).toHaveText('Equipo registrado.');
    await expect(fila).toContainText('Bodega');

    await fila.getByRole('link', { name: 'Editar' }).click();
    await page.fill('#usuario', 'Luis');
    await page.getByRole('button', { name: 'Guardar' }).click();
    await expect(fila).toContainText('Luis');

    // Primero se cancela y luego se confirma
    page.once('dialog', (d) => d.dismiss());
    await fila.getByRole('button', { name: 'Eliminar' }).click();
    await expect(fila).toBeVisible();

    page.once('dialog', (d) => d.accept());
    await fila.getByRole('button', { name: 'Eliminar' }).click();
    await expect(page.getByRole('status')).toHaveText('Equipo eliminado.');
    await expect(fila).toHaveCount(0);

    await page.getByRole('button', { name: 'Demo' }).click();
    await page.getByRole('link', { name: 'Log Out' }).first().click();
    await page.goto('/equipos');
    await expect(page).toHaveURL(/\/login$/);

    expect(errores.filter((e) => e.includes('Content Security Policy'))).toEqual([]);
});
