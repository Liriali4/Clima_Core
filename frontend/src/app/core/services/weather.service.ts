import { Injectable } from '@angular/core';
import { Observable } from 'rxjs';
import { ApiService } from './api.service';

export interface WeatherData {
  city: string;
  country: string;
  lat: number | null;
  lon: number | null;
  temperature: number;
  feels_like: number;
  temp_min: number;
  temp_max: number;
  pressure: number;
  humidity: number;
  description: string;
  main: string;
  icon: string;
  wind_speed: number;
  wind_deg: number | null;
  clouds: number;
  visibility: number | null;
  sunrise: number;
  sunset: number;
  timezone: number;
  dt: number;
}

export interface ForecastItem {
  dt: number;
  temperature: number;
  feels_like: number;
  temp_min: number;
  temp_max: number;
  pressure: number;
  humidity: number;
  description: string;
  main: string;
  icon: string;
  wind_speed: number;
  clouds: number;
  pop: number;
}

export interface ForecastData {
  city: string;
  country: string;
  forecast: ForecastItem[];
}

export interface WeatherResponse {
  success: boolean;
  message?: string;
  data: WeatherData;
}

export interface ForecastResponse {
  success: boolean;
  message?: string;
  data: ForecastData;
}

@Injectable({
  providedIn: 'root'
})
export class WeatherService {

  constructor(private apiService: ApiService) { }

  getCurrentWeather(city: string): Observable<WeatherResponse> {
    return this.apiService.get<WeatherResponse>(`/weather/current?city=${encodeURIComponent(city)}`);
  }

  getWeatherByCoordinates(lat: number, lon: number): Observable<WeatherResponse> {
    return this.apiService.get<WeatherResponse>(`/weather/current?lat=${lat}&lon=${lon}`);
  }

  getForecast(city: string, days: number = 7): Observable<ForecastResponse> {
    return this.apiService.get<ForecastResponse>(`/weather/forecast?city=${encodeURIComponent(city)}&days=${days}`);
  }

  getWeatherIconUrl(icon: string): string {
    return `https://openweathermap.org/img/wn/${icon}@2x.png`;
  }

  getWindDirection(degrees: number | null): string {
    if (degrees === null) return 'N/A';
    
    const directions = ['N', 'NE', 'E', 'SE', 'S', 'SW', 'W', 'NW'];
    const index = Math.round(degrees / 45) % 8;
    return directions[index];
  }

  formatTime(timestamp: number, timezone: number): string {
    const date = new Date((timestamp + timezone) * 1000);
    return date.toUTCString();
  }
}
