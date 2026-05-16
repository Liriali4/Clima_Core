import { Injectable } from '@angular/core';
import { Observable } from 'rxjs';
import { ApiService } from './api.service';

export interface HistoryItem {
  id: number;
  user_id: number;
  query: string;
  searched_at: string;
}

export interface HistoryResponse {
  success: boolean;
  message?: string;
  data: HistoryItem[] | HistoryItem;
}

@Injectable({
  providedIn: 'root'
})
export class HistoryService {

  constructor(private apiService: ApiService) { }

  getHistory(limit: number = 20): Observable<HistoryResponse> {
    return this.apiService.get<HistoryResponse>(`/history?limit=${limit}`);
  }

  addToHistory(query: string): Observable<HistoryResponse> {
    return this.apiService.post<HistoryResponse>('/history', { query });
  }

  deleteHistoryItem(id: number): Observable<HistoryResponse> {
    return this.apiService.delete<HistoryResponse>(`/history/${id}`);
  }

  clearHistory(): Observable<HistoryResponse> {
    return this.apiService.delete<HistoryResponse>('/history');
  }

  exportCSV(): void {
    this.apiService.download('/export/history/csv')
      .subscribe(blob => {
        const url = window.URL.createObjectURL(blob);
        const anchor = document.createElement('a');
        anchor.href = url;
        anchor.download = `search_history_${new Date().toISOString().slice(0,10)}.csv`;
        document.body.appendChild(anchor);
        anchor.click();
        document.body.removeChild(anchor);
        window.URL.revokeObjectURL(url);
      });
  }
}
