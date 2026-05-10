import { Injectable } from '@angular/core';
import { Observable } from 'rxjs';
import { ApiService } from './api.service';

export interface Favorite {
  id: number;
  user_id: number;
  location: string;
  created_at: string;
}

export interface FavoriteResponse {
  success: boolean;
  message?: string;
  data: Favorite[] | Favorite;
}

@Injectable({
  providedIn: 'root'
})
export class FavoriteService {

  constructor(private apiService: ApiService) { }

  getFavorites(): Observable<FavoriteResponse> {
    return this.apiService.get<FavoriteResponse>('/favorites');
  }

  addFavorite(location: string): Observable<FavoriteResponse> {
    return this.apiService.post<FavoriteResponse>('/favorites', { location });
  }

  removeFavorite(id: number): Observable<FavoriteResponse> {
    return this.apiService.delete<FavoriteResponse>(`/favorites/${id}`);
  }

  exportCSV(): void {
    window.open('http://localhost:8000/export/favorites/csv', '_blank');
  }
}
