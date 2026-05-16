import { Component, OnInit } from '@angular/core';
import { AuthService } from '../../core/services/auth.service';
import { ThemeService } from '../../core/services/theme.service';
import { LanguageService } from '../../core/services/language.service';

@Component({
  selector: 'app-profile',
  templateUrl: './profile.component.html',
  styleUrls: ['./profile.component.css']
})
export class ProfileComponent implements OnInit {
  currentUser: any = null;
  showPasswordSection = false;
  currentLanguage = 'pt';
  currentTheme = 'dark';

  constructor(
    private authService: AuthService,
    private themeService: ThemeService,
    private languageService: LanguageService
  ) { }

  ngOnInit(): void {
    this.currentUser = this.authService.getUser();
    this.themeService.theme$.subscribe(theme => this.currentTheme = theme);
    this.languageService.language$.subscribe(lang => this.currentLanguage = lang);
  }

  get initial(): string {
    return this.currentUser?.username ? this.currentUser.username.charAt(0).toUpperCase() : '?';
  }

  togglePasswordForm(): void {
    this.showPasswordSection = !this.showPasswordSection;
  }

  switchTheme(): void {
    this.themeService.toggleTheme();
    const preferred_theme = this.themeService.getCurrentTheme();
    this.authService.updateProfile({ preferred_theme }).subscribe({
      error: () => {}
    });
  }

  switchLanguage(): void {
    this.languageService.toggleLanguage();
    const preferred_language = this.languageService.getCurrentLanguage();
    this.authService.updateProfile({ preferred_language }).subscribe({
      error: () => {}
    });
  }
}
