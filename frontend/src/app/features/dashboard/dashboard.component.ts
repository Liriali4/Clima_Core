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
  forecast: any[] = [];
  isLoading = true;
  themeClass = 'clear-day';
  activeCity = 'Luanda';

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
    this.loadCityWeather(this.activeCity);
    this.loadFavorites();
    this.loadRecentSearches();
  }

  detectUserLocation(): void {
    if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(
        (position) => {
          this.loadWeatherByCoordinates(position.coords.latitude, position.coords.longitude);
        },
        () => {
          this.loadCityWeather(this.activeCity);
        }
      );
    } else {
      this.loadCityWeather(this.activeCity);
    }
  }

  loadWeatherByCoordinates(lat: number, lon: number): void {
    this.weatherService.getWeatherByCoordinates(lat, lon).subscribe({
      next: (response: any) => {
        if (response.success) {
          this.currentWeather = response.data;
          this.activeCity = response.data.city;
          this.setDashboardTheme(this.currentWeather);
          this.loadForecast(this.activeCity);
        } else {
          this.loadCityWeather(this.activeCity);
        }
        this.isLoading = false;
      },
      error: () => {
        this.loadCityWeather(this.activeCity);
      }
    });
  }

  loadCityWeather(city: string): void {
    this.weatherService.getCurrentWeather(city).subscribe({
      next: (response: any) => {
        if (response.success) {
          this.currentWeather = response.data;
          this.activeCity = response.data.city;
          this.setDashboardTheme(this.currentWeather);
          this.loadForecast(this.activeCity);
        }
        this.isLoading = false;
      },
      error: () => {
        this.isLoading = false;
      }
    });
  }

  loadForecast(city: string): void {
    this.weatherService.getForecast(city, 7).subscribe({
      next: (response: any) => {
        if (response.success && response.data) {
          this.forecast = this.extractDailyForecast(response.data.forecast);
        } else {
          this.forecast = [];
        }
      },
      error: () => {
        this.forecast = [];
      }
    });
  }

  extractDailyForecast(forecastList: any[]): any[] {
    const days: { [key: string]: any } = {};

    forecastList.forEach(item => {
      const date = new Date(item.dt * 1000);
      const key = date.toLocaleDateString('pt-PT', { weekday: 'short', day: 'numeric', month: 'numeric' });
      if (!days[key]) {
        days[key] = {
          day: key,
          temp_min: item.temp_min,
          temp_max: item.temp_max,
          humidity: item.humidity,
          wind_speed: item.wind_speed,
          description: item.description,
          icon: item.icon
        };
      } else {
        days[key].temp_min = Math.min(days[key].temp_min, item.temp_min);
        days[key].temp_max = Math.max(days[key].temp_max, item.temp_max);
      }
    });

    return Object.values(days).slice(0, 7);
  }

  setDashboardTheme(weather: any): void {
    const main = weather?.main?.toLowerCase() || 'clear';
    const phase = this.getDayPhase(weather?.dt, weather?.timezone);

    if (main.includes('rain') || main.includes('drizzle')) {
      this.themeClass = 'rain';
    } else if (main.includes('thunderstorm')) {
      this.themeClass = 'thunderstorm';
    } else if (main.includes('cloud')) {
      this.themeClass = 'clouds';
    } else if (main.includes('mist') || main.includes('fog')) {
      this.themeClass = 'mist';
    } else if (phase === 'night') {
      this.themeClass = 'clear-night';
    } else if (phase === 'sunset') {
      this.themeClass = 'sunset';
    } else {
      this.themeClass = 'clear-day';
    }
  }

  getDayPhase(dt: number, timezone: number): string {
    if (!dt || timezone === undefined) {
      return 'day';
    }

    const localHour = new Date((dt + timezone) * 1000).getUTCHours();
    if (localHour >= 19 || localHour < 6) {
      return 'night';
    }
    if (localHour >= 17) {
      return 'sunset';
    }
    if (localHour >= 12) {
      return 'afternoon';
    }
    if (localHour >= 8) {
      return 'morning';
    }
    return 'day';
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
