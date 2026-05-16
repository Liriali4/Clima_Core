import { Component, OnInit } from '@angular/core';
import { ActivatedRoute } from '@angular/router';
import { DomSanitizer, SafeResourceUrl } from '@angular/platform-browser';
import { WeatherService, WeatherData } from '../../core/services/weather.service';
import { FavoriteService } from '../../core/services/favorite.service';
import { HistoryService } from '../../core/services/history.service';

@Component({
  selector: 'app-weather',
  templateUrl: './weather.component.html',
  styleUrls: ['./weather.component.css']
})
export class WeatherComponent implements OnInit {
  weatherData: WeatherData | null = null;
  isLoading = false;
  errorMessage = '';
  searchCity = '';
  defaultCity = 'Luanda';
  isFavorite = false;
  favoriteId: number | null = null;
  favoriteLoading = false;
  forecast: any[] = [];
  mapUrl: SafeResourceUrl | null = null;

  constructor(
    private weatherService: WeatherService,
    private favoriteService: FavoriteService,
    private historyService: HistoryService,
    private route: ActivatedRoute,
    private sanitizer: DomSanitizer
  ) { }

  ngOnInit(): void {
    // Check if there's a city parameter from query params
    this.route.queryParams.subscribe(params => {
      const city = params['city'];
      if (city) {
        this.loadWeather(city);
      } else {
        this.loadWeather(this.defaultCity);
      }
    });
  }

  onSearch(): void {
    if (this.searchCity.trim()) {
      this.loadWeather(this.searchCity.trim());
    }
  }

  loadWeather(city: string): void {
    this.isLoading = true;
    this.errorMessage = '';
    this.weatherData = null;
    this.forecast = [];
    this.mapUrl = null;
    this.isFavorite = false;
    this.favoriteId = null;

    this.weatherService.getCurrentWeather(city).subscribe({
      next: (response) => {
        this.isLoading = false;
        if (response.success && response.data) {
          this.weatherData = response.data;
          this.mapUrl = this.buildMapUrl(response.data);
          this.searchCity = '';
          this.checkIfFavorite(response.data.city);
          this.loadForecast(response.data.city);

          // Auto-save to history
          this.historyService.addToHistory(city).subscribe({
            error: (error) => console.error('Failed to save to history:', error)
          });
        }
      },
      error: (error) => {
        this.isLoading = false;
        this.errorMessage = error.error?.error || 'Falha ao carregar dados meteorológicos. Por favor, tente novamente.';
        console.error('Weather error:', error);
      }
    });
  }

  loadForecast(city: string): void {
    this.weatherService.getForecast(city, 7).subscribe({
      next: (response) => {
        this.forecast = response.success && response.data
          ? this.extractDailyForecast(response.data.forecast)
          : [];
      },
      error: () => {
        this.forecast = [];
      }
    });
  }

  buildMapUrl(weather: WeatherData): SafeResourceUrl | null {
    if (weather.lat === null || weather.lon === null) {
      return null;
    }

    const delta = 0.08;
    const bbox = [
      weather.lon - delta,
      weather.lat - delta,
      weather.lon + delta,
      weather.lat + delta
    ].join(',');
    const url = `https://www.openstreetmap.org/export/embed.html?bbox=${bbox}&layer=mapnik&marker=${weather.lat},${weather.lon}`;
    return this.sanitizer.bypassSecurityTrustResourceUrl(url);
  }

  extractDailyForecast(forecastList: any[]): any[] {
    const days: { [key: string]: any } = {};

    forecastList.forEach(item => {
      const date = new Date(item.dt * 1000);
      const key = date.toISOString().slice(0, 10);

      if (!days[key]) {
        days[key] = {
          date,
          label: date.toLocaleDateString('pt-PT', { weekday: 'short', day: '2-digit', month: '2-digit' }),
          temp_min: item.temp_min,
          temp_max: item.temp_max,
          pop: item.pop || 0,
          description: item.description,
          icon: item.icon
        };
      } else {
        days[key].temp_min = Math.min(days[key].temp_min, item.temp_min);
        days[key].temp_max = Math.max(days[key].temp_max, item.temp_max);
        days[key].pop = Math.max(days[key].pop, item.pop || 0);
      }
    });

    return Object.values(days).slice(0, 7);
  }

  checkIfFavorite(city: string): void {
    this.favoriteService.getFavorites().subscribe({
      next: (response) => {
        if (response.success && Array.isArray(response.data)) {
          const found = (response.data as any[]).find(
            (f: any) => f.location.toLowerCase() === city.toLowerCase()
          );
          this.isFavorite = !!found;
          this.favoriteId = found ? found.id : null;
        }
      },
      error: () => {}
    });
  }

  toggleFavorite(): void {
    if (this.favoriteLoading || !this.weatherData) return;
    this.favoriteLoading = true;

    if (this.isFavorite && this.favoriteId !== null) {
      this.favoriteService.removeFavorite(this.favoriteId).subscribe({
        next: () => {
          this.isFavorite = false;
          this.favoriteId = null;
          this.favoriteLoading = false;
        },
        error: () => { this.favoriteLoading = false; }
      });
    } else {
      this.favoriteService.addFavorite(this.weatherData.city).subscribe({
        next: (response) => {
          if (response.success && response.data && !Array.isArray(response.data)) {
            this.isFavorite = true;
            this.favoriteId = (response.data as any).id;
          }
          this.favoriteLoading = false;
        },
        error: () => { this.favoriteLoading = false; }
      });
    }
  }

  getWeatherIcon(icon: string): string {
    return this.weatherService.getWeatherIconUrl(icon);
  }

  getWindDirection(degrees: number | null): string {
    return this.weatherService.getWindDirection(degrees);
  }

  formatTime(timestamp: number): string {
    const date = new Date(timestamp * 1000);
    return date.toLocaleTimeString('pt-PT', { hour: '2-digit', minute: '2-digit' });
  }
}
