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
  statusType: 'success' | 'error' | '' = '';

  constructor(private apiService: ApiService) { }

  exportPdf(): void {
    const city = this.selectedCity.trim() || 'Luanda';
    if (!city || this.isLoading) return;

    this.isLoading = true;
    this.statusMessage = '';
    this.statusType = '';

    this.apiService.download(`/export/report/pdf?city=${encodeURIComponent(city)}`)
      .subscribe({
        next: (blob: Blob) => {
          if (blob.type.includes('application/json')) {
            this.isLoading = false;
            this.statusType = 'error';
            this.statusMessage = 'Nao foi possivel gerar o PDF. Verifique a cidade e tente novamente.';
            return;
          }

          const url = window.URL.createObjectURL(blob);
          const anchor = document.createElement('a');
          anchor.href = url;
          anchor.download = `weather_report_${city.replace(/\s+/g, '_')}_${new Date().toISOString().slice(0,19).replace(/:/g, '-')}.pdf`;
          document.body.appendChild(anchor);
          anchor.click();
          document.body.removeChild(anchor);
          window.URL.revokeObjectURL(url);
          this.isLoading = false;
          this.statusType = 'success';
          this.statusMessage = 'Relatorio gerado com sucesso.';
        },
        error: () => {
          this.isLoading = false;
          this.statusType = 'error';
          this.statusMessage = 'Falha ao gerar relatorio. Tente novamente.';
        }
      });
  }
}
