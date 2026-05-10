import { Component, OnInit } from '@angular/core';
import { FavoriteService, Favorite } from '../../core/services/favorite.service';
import { WeatherService } from '../../core/services/weather.service';
import { Router } from '@angular/router';

@Component({
  selector: 'app-favorites',
  templateUrl: './favorites.component.html',
  styleUrls: ['./favorites.component.css']
})
export class FavoritesComponent implements OnInit {
  favorites: Favorite[] = [];
  isLoading = false;
  errorMessage = '';
  newLocation = '';
  isAdding = false;
  weatherData: any = {};

  constructor(
    private favoriteService: FavoriteService,
    private weatherService: WeatherService,
    private router: Router
  ) { }

  ngOnInit(): void {
    this.loadFavorites();
  }

  loadFavorites(): void {
    this.isLoading = true;
    this.errorMessage = '';
    
    this.favoriteService.getFavorites().subscribe({
      next: (response) => {
        this.isLoading = false;
        if (response.success) {
          this.favorites = response.data as Favorite[];
          // Load weather for each favorite
          this.loadWeatherForFavorites();
        }
      },
      error: (error) => {
        this.isLoading = false;
        this.errorMessage = error.error?.error || 'Failed to load favorites';
      }
    });
  }

  loadWeatherForFavorites(): void {
    this.favorites.forEach(fav => {
      this.weatherService.getCurrentWeather(fav.location).subscribe({
        next: (response: any) => {
          if (response.success) {
            this.weatherData[fav.location] = response.data;
          }
        }
      });
    });
  }

  addFavorite(): void {
    if (!this.newLocation.trim()) return;

    this.isAdding = true;
    this.errorMessage = '';

    this.favoriteService.addFavorite(this.newLocation.trim()).subscribe({
      next: (response) => {
        this.isAdding = false;
        if (response.success) {
          this.newLocation = '';
          this.loadFavorites();
        }
      },
      error: (error) => {
        this.isAdding = false;
        this.errorMessage = error.error?.error || 'Failed to add favorite';
      }
    });
  }

  removeFavorite(id: number): void {
    if (!confirm('Remove this location from favorites?')) return;

    this.favoriteService.removeFavorite(id).subscribe({
      next: (response) => {
        if (response.success) {
          this.loadFavorites();
        }
      },
      error: (error) => {
        this.errorMessage = error.error?.error || 'Failed to remove favorite';
      }
    });
  }

  viewWeather(location: string): void {
    this.router.navigate(['/weather'], { queryParams: { city: location } });
  }

  exportCSV(): void {
    this.favoriteService.exportCSV();
  }

  getWeatherIcon(condition: string): string {
    const icons: any = {
      'clear': '☀️',
      'clouds': '☁️',
      'rain': '🌧️',
      'snow': '❄️',
      'thunderstorm': '⛈️',
      'drizzle': '🌦️',
      'mist': '🌫️',
      'fog': '🌫️'
    };
    return icons[condition?.toLowerCase()] || '🌤️';
  }

  getTemp(location: string): string {
    const weather = this.weatherData[location];
    return weather?.main?.temp ? Math.round(weather.main.temp) + '°C' : '--';
  }
}
