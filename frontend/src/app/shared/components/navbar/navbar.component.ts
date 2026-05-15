import { Component, OnInit } from '@angular/core';
import { AuthService } from '../../../core/services/auth.service';
import { ThemeService } from '../../../core/services/theme.service';
import { TranslationService } from '../../../core/services/translation.service';
import { Router, NavigationEnd } from '@angular/router';
import { filter } from 'rxjs/operators';

@Component({
  selector: 'app-navbar',
  templateUrl: './navbar.component.html',
  styleUrls: ['./navbar.component.css']
})
export class NavbarComponent implements OnInit {
  isDarkMode = false;
  isMenuOpen = false;
  showLanguageMenu = false;
  showNavbar = true;
  isLandingPage = false;
  isDesktop = true;
  currentLanguage = 'pt';
  availableLanguages: { code: string; name: string }[] = [];

  constructor(
    private authService: AuthService,
    private themeService: ThemeService,
    private translationService: TranslationService,
    private router: Router
  ) { }

  ngOnInit(): void {
    // Subscribe to theme changes
    this.themeService.theme$.subscribe(theme => {
      this.isDarkMode = theme === 'dark';
    });

    // Subscribe to language changes
    this.translationService.currentLanguage$.subscribe(lang => {
      this.currentLanguage = lang;
    });

    this.availableLanguages = this.translationService.getAvailableLanguages();

    // Check if we're on landing page
    this.router.events.pipe(
      filter(event => event instanceof NavigationEnd)
    ).subscribe((event: any) => {
      this.isLandingPage = event.url === '/' || event.url === '';
      this.showNavbar = !this.isLandingPage;
    });

    // Detect window size
    this.checkWindowSize();
    window.addEventListener('resize', () => this.checkWindowSize());

    // Initial check
    this.isLandingPage = this.router.url === '/' || this.router.url === '';
    this.showNavbar = !this.isLandingPage;
  }

  checkWindowSize(): void {
    this.isDesktop = window.innerWidth > 768;
  }

  isAuthenticated(): boolean {
    return this.authService.isAuthenticated();
  }

  toggleTheme(): void {
    this.themeService.toggleTheme();
  }

  toggleMenu(): void {
    this.isMenuOpen = !this.isMenuOpen;
  }

  toggleLanguageMenu(): void {
    this.showLanguageMenu = !this.showLanguageMenu;
  }

  setLanguage(code: string): void {
    this.translationService.setLanguage(code);
    this.showLanguageMenu = false;
  }

  logout(): void {
    this.authService.logout();
    this.router.navigate(['/']);
  }

  navigateToLogin(): void {
    this.router.navigate(['/auth/login']);
  }

  navigateToRegister(): void {
    this.router.navigate(['/auth/register']);
  }
}