import { Component, OnInit } from '@angular/core';
import { ActivatedRoute } from '@angular/router';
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
  defaultCity = 'Lisboa';

  constructor(
    private weatherService: WeatherService,
    private favoriteService: FavoriteService,
    private historyService: HistoryService,
    private route: ActivatedRoute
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

    this.weatherService.getCurrentWeather(city).subscribe({
      next: (response) => {
        this.isLoading = false;
        if (response.success && response.data) {
          this.weatherData = response.data;
          this.searchCity = '';
          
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

  addToFavorites(): void {
    if (this.weatherData) {
      this.favoriteService.addFavorite(this.weatherData.city).subscribe({
        next: (response) => {
          if (response.success) {
            alert('Adicionado aos favoritos com sucesso!');
          }
        },
        error: (error) => {
          const errorMsg = error.error?.error || 'Falha ao adicionar favorito';
          alert(errorMsg);
        }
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
