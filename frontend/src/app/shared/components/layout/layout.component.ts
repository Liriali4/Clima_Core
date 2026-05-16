import { Component, OnInit } from '@angular/core';
import { Router, NavigationEnd } from '@angular/router';
import { AuthService } from '../../../core/services/auth.service';
import { ThemeService } from '../../../core/services/theme.service';
import { LanguageService, Language } from '../../../core/services/language.service';
import { filter } from 'rxjs/operators';

@Component({
  selector: 'app-layout',
  templateUrl: './layout.component.html',
  styleUrls: ['./layout.component.css']
})
export class LayoutComponent implements OnInit {
  isSidebarCollapsed = false;
  isDarkMode = true;
  showLayout = false;
  currentRoute = '';
  currentLanguage: Language = 'pt';
  isAdmin = false;

  constructor(
    private router: Router,
    private authService: AuthService,
    private themeService: ThemeService,
    private languageService: LanguageService
  ) {}

  ngOnInit(): void {
    // Check if we should show layout
    this.router.events.pipe(
      filter(event => event instanceof NavigationEnd)
    ).subscribe((event: any) => {
      this.currentRoute = event.url;
      this.showLayout = this.shouldShowLayout(event.url);
      this.isAdmin = this.authService.getUser()?.role === 'admin';
    });

    // Initial check
    this.showLayout = this.shouldShowLayout(this.router.url);
    this.isAdmin = this.authService.getUser()?.role === 'admin';

    // Subscribe to theme
    this.themeService.theme$.subscribe(theme => {
      this.isDarkMode = theme === 'dark';
    });

    // Subscribe to language
    this.languageService.language$.subscribe(lang => {
      this.currentLanguage = lang;
    });
  }

  private shouldShowLayout(url: string): boolean {
    const publicRoutes = ['/', '/auth/login', '/auth/register'];
    return !publicRoutes.includes(url) && this.authService.isAuthenticated();
  }

  toggleSidebar(): void {
    this.isSidebarCollapsed = !this.isSidebarCollapsed;
  }

  toggleTheme(): void {
    this.themeService.toggleTheme();
  }

  toggleLanguage(): void {
    this.languageService.toggleLanguage();
  }

  logout(): void {
    this.authService.logout();
    this.router.navigate(['/']);
  }

  isActive(route: string): boolean {
    return this.currentRoute.includes(route);
  }
}
