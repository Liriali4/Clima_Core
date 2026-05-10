import { Component, OnInit } from '@angular/core';
import { HistoryService, HistoryItem } from '../../core/services/history.service';
import { Router } from '@angular/router';

@Component({
  selector: 'app-history',
  templateUrl: './history.component.html',
  styleUrls: ['./history.component.css']
})
export class HistoryComponent implements OnInit {
  history: HistoryItem[] = [];
  isLoading = false;
  errorMessage = '';

  constructor(
    private historyService: HistoryService,
    private router: Router
  ) { }

  ngOnInit(): void {
    this.loadHistory();
  }

  loadHistory(): void {
    this.isLoading = true;
    this.errorMessage = '';
    this.historyService.getHistory(50).subscribe({
      next: (response) => {
        this.isLoading = false;
        if (response.success) {
          this.history = response.data as HistoryItem[];
        }
      },
      error: (error) => {
        this.isLoading = false;
        this.errorMessage = error.error?.error || 'Failed to load history';
      }
    });
  }

  clearHistory(): void {
    if (confirm('Are you sure you want to clear all search history?')) {
      this.historyService.clearHistory().subscribe({
        next: () => {
          this.loadHistory();
        },
        error: (error) => {
          alert('Failed to clear history');
        }
      });
    }
  }

  exportCSV(): void {
    this.historyService.exportCSV();
  }

  searchAgain(location: string): void {
    this.router.navigate(['/weather'], { queryParams: { city: location } });
  }
}
