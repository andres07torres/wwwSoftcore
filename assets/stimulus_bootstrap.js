import { startStimulusApp } from '@symfony/stimulus-bundle';
import CookieConsentController from './controllers/cookie_consent_controller.js';
import LanguageSwitcherController from './controllers/language_switcher_controller.js';

const app = startStimulusApp();
app.register('cookie-consent', CookieConsentController);
app.register('language-switcher', LanguageSwitcherController);

export { app };
