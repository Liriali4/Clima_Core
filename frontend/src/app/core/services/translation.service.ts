import { Injectable } from '@angular/core';
import { BehaviorSubject, Observable } from 'rxjs';

@Injectable({
  providedIn: 'root'
})
export class TranslationService {
  private currentLanguage = new BehaviorSubject<string>('pt');
  private translations: { [key: string]: any } = {};

  currentLanguage$ = this.currentLanguage.asObservable();

  constructor() {
    this.initializeLanguage();
    this.loadTranslations();
  }

  private initializeLanguage(): void {
    const savedLanguage = localStorage.getItem('language') || 'pt';
    this.currentLanguage.next(savedLanguage);
  }

  private loadTranslations(): void {
    // Static translations - will be imported at compile time
    this.translations['pt'] = {
      common: { language: 'Português' },
      navigation: { home: 'Início' }
    };
    this.translations['en'] = {
      common: { language: 'English' },
      navigation: { home: 'Home' }
    };
  }

  getCurrentLanguage(): string {
    return this.currentLanguage.value;
  }

  setLanguage(language: string): void {
    if (['pt', 'en'].includes(language)) {
      this.currentLanguage.next(language);
      localStorage.setItem('language', language);
      document.documentElement.lang = language;
    }
  }

  get(key: string, params?: any): string {
    const keys = key.split('.');
    let value = this.translations[this.currentLanguage.value];

    for (const k of keys) {
      value = value?.[k];
    }

    if (!value) {
      return key;
    }

    if (params) {
      Object.keys(params).forEach(param => {
        value = value.replace(`:${param}`, params[param]);
      });
    }

    return value;
  }

  getLanguageName(code: string): string {
    return code === 'pt' ? 'Português' : 'English';
  }

  getAvailableLanguages(): { code: string; name: string }[] {
    return [
      { code: 'pt', name: 'Português' },
      { code: 'en', name: 'English' }
    ];
  }
}
