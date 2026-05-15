import { Component, OnInit } from '@angular/core';
import { WeatherService } from '../../core/services/weather.service';
import { FavoriteService } from '../../core/services/favorite.service';
import { HistoryService } from '../../core/services/history.service';
import { Router } from '@angular/router';

@Component({
  selector: 'app-dashboard',
  templateUrl: './dashboard.component.html',
  styleUrls: ['./dashboard.component.css']
})
export class DashboardComponent implements OnInit {
  currentWeather: any = null;
  favorites: any[] = [];
  recentSearches: any[] = [];
  isLoading = true;

  constructor(
    private weatherService: WeatherService,
    private favoriteService: FavoriteService,
    private historyService: HistoryService,
    private router: Router
  ) { }

  ngOnInit(): void {
    this.loadDashboard();
  }

  loadDashboard(): void {
    this.isLoading = true;
    this.detectUserLocation();
    this.loadFavorites();
    this.loadRecentSearches();
  }

  detectUserLocation(): void {
    if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(
        (position) => {
          this.loadWeatherByCoordinates(
            position.coords.latitude,
            position.coords.longitude
          );
        },
        (error) => {
          // Fallback to Lisbon if geolocation fails
          this.loadDefaultWeather();
        }
      );
    } else {
      this.loadDefaultWeather();
    }
  }

  loadWeatherByCoordinates(lat: number, lon: number): void {
    this.weatherService.getWeatherByCoordinates(lat, lon).subscribe({
      next: (response: any) => {
        if (response.success) {
          this.currentWeather = response.data;
        } else {
          this.loadDefaultWeather();
        }
        this.isLoading = false;
      },
      error: () => {
        this.loadDefaultWeather();
      }
    });
  }

  loadDefaultWeather(): void {
    this.weatherService.getCurrentWeather('Lisbon').subscribe({
      next: (response: any) => {
        if (response.success) {
          this.currentWeather = response.data;
        }
        this.isLoading = false;
      },
      error: () => {
        this.isLoading = false;
      }
    });
  }

  loadFavorites(): void {
    this.favoriteService.getFavorites().subscribe({
      next: (response: any) => {
        if (response.success) {
          this.favorites = response.data || [];
        }
      },
      error: () => {
        this.favorites = [];
      }
    });
  }

  loadRecentSearches(): void {
    this.historyService.getHistory().subscribe({
      next: (response: any) => {
        this.recentSearches = response.success ? (response.data || []) : [];
      },
      error: () => { this.recentSearches = []; }
    });
  }

  searchWeather(location: string): void {
    if (location) {
      this.router.navigate(['/weather'], { queryParams: { city: location } });
    }
  }

  getWeatherIconUrl(icon: string): string {
    return this.weatherService.getWeatherIconUrl(icon);
  }

  goToWeather(): void {
    this.router.navigate(['/weather']);
  }

  goToFavorites(): void {
    this.router.navigate(['/favorites']);
  }

  goToHistory(): void {
    this.router.navigate(['/history']);
  }
}