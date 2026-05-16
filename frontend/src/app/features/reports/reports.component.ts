import { Component } from '@angular/core';
import { ApiService } from '../../core/services/api.service';

@Component({
  selector: 'app-reports',
  templateUrl: './reports.component.html',
  styleUrls: ['./reports.component.css']
})
export class ReportsComponent {
  selectedCity = 'Luanda';
  isLoading = false;
  statusMessage = '';

  constructor(private apiService: ApiService) { }

  exportPdf(): void {
    this.isLoading = true;
    this.statusMessage = '';
    const city = this.selectedCity.trim() || 'Luanda';

    this.apiService.download(`/export/report/pdf?city=${encodeURIComponent(city)}`)
      .subscribe({
        next: (blob: Blob) => {
          const url = window.URL.createObjectURL(blob);
          const anchor = document.createElement('a');
          anchor.href = url;
          anchor.download = `weather_report_${city.replace(/\s+/g, '_')}_${new Date().toISOString().slice(0,19).replace(/:/g, '-')}.pdf`;
          document.body.appendChild(anchor);
          anchor.click();
          document.body.removeChild(anchor);
          window.URL.revokeObjectURL(url);
          this.isLoading = false;
          this.statusMessage = 'Relatório gerado com sucesso.';
        },
        error: () => {
          this.isLoading = false;
          this.statusMessage = 'Falha ao gerar relatório. Tente novamente.';
        }
      });
  }
}
