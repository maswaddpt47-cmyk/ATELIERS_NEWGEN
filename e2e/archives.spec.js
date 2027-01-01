// Import des archives 2022-2025 (AG-080) : analyse au choix du fichier, écriture
// seulement au clic « Importer ». Serveur simulé.
const { test, expect } = require('@playwright/test');

test('Admin — archives : analyse puis import', async ({ page, baseURL }) => {
  const errs = []; page.on('pageerror', e => errs.push(e.message));
  const appels = [];
  await page.route('**/ateliers-numeriques.alwaysdata.net/**', async route => {
    const q = new URLSearchParams(route.request().postData() || ''); const url = route.request().url();
    const action = q.get('action') || new URL(url).searchParams.get('action');
    let r = { ok: true };
    if (action === 'checkPassword') r = { ok: true, role: 'admin', token: 'a'.repeat(64) };
    else if (action === 'getAll') r = { ok: true, entries: [], years: [], lists: { statuts: ['Réalisé'], conseillers: ['Alice Martin'], publics: [], materiels: [] }, config: {}, role: 'admin' };
    else if (action === 'getComptes') r = { ok: true, comptes: [{ conseiller: 'Alice Martin', role: 'admin', actif: 'OUI' }] };
    else if (action === 'etatSauvegardes') r = { ok: true, copies: [], jours: 30, chiffree: '' };
    else if (action === 'importArchives') {
      const confirmer = q.get('confirmer'); appels.push(confirmer);
      r = { ok: true, ecrits: confirmer === '1' ? 3 : 0, nb_refus: 0, refus: [], communes: ['AGEN'],
        annees: [{ annee: '2023', lus: 3, deja_en_base: 0, a_importer: 3, statuts: { 'Réalisé': 3 }, presents: 12, sans_presents: 0, non_numeriques: 0 }] };
    }
    await route.fulfill({ status: 200, contentType: 'application/json', body: JSON.stringify(r) });
  });
  await page.goto(baseURL + '/admin.html');
  const pwd = page.locator('input[type="password"]').first();
  await pwd.waitFor({ timeout: 10000 });
  await page.locator('select').first().selectOption({ index: 1 }).catch(() => {});
  await pwd.fill('test'); await page.getByRole('button', { name: 'Connexion' }).click();
  await page.getByRole('button', { name: /Sauvegardes/ }).first().click();
  await page.getByLabel('Classeur d’archives').setInputFiles({ name: 'fictif.xlsx', mimeType: 'application/octet-stream', buffer: Buffer.from('fictif') });
  const importer = page.getByRole('button', { name: 'Importer 3 ateliers' });
  await expect(importer).toBeEnabled();
  expect(appels).toEqual(['0']);
  await importer.click();
  await expect(page.getByText(/3 ateliers importés\. Cocher/)).toBeVisible();
  expect(appels).toEqual(['0', '1']);
  // Sans recharger : l'année importée est proposée au sélecteur.
  await page.getByRole('button', { name: 'Années chargées' }).filter({ visible: true }).first().click();
  await expect(page.getByRole('group', { name: 'Années chargées' }).getByRole('checkbox', { name: '2023' })).toHaveCount(1);
  expect(errs).toEqual([]);
});
