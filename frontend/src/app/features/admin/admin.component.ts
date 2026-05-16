import { Component, OnInit } from '@angular/core';
import { Router } from '@angular/router';
import { ApiService } from '../../core/services/api.service';
import { AuthService } from '../../core/services/auth.service';

@Component({
  selector: 'app-admin',
  templateUrl: './admin.component.html',
  styleUrls: ['./admin.component.css']
})
export class AdminComponent implements OnInit {
  users: any[] = [];
  isLoading = true;
  error = '';
  searchQuery = '';
  actionMessage = '';

  constructor(
    private apiService: ApiService,
    private authService: AuthService,
    private router: Router
  ) {}

  ngOnInit(): void {
    const user = this.authService.getUser();
    if (user?.role !== 'admin') {
      this.router.navigate(['/dashboard']);
      return;
    }
    this.loadUsers();
  }

  loadUsers(): void {
    this.isLoading = true;
    this.error = '';
    this.actionMessage = '';
    this.apiService.get<any>('/admin/users').subscribe({
      next: (response: any) => {
        this.users = response.success ? (response.data?.users || []) : [];
        this.isLoading = false;
      },
      error: () => {
        this.error = 'Não foi possível carregar os utilizadores.';
        this.isLoading = false;
      }
    });
  }

  get filteredUsers(): any[] {
    if (!this.searchQuery.trim()) return this.users;
    const q = this.searchQuery.toLowerCase();
    return this.users.filter(u =>
      u.username.toLowerCase().includes(q) || u.email.toLowerCase().includes(q)
    );
  }

  getInitial(username: string): string {
    return username ? username.charAt(0).toUpperCase() : '?';
  }

  isCurrentUser(user: any): boolean {
    return user.id === this.authService.getUser()?.id;
  }

  toggleRole(user: any): void {
    const nextRole = user.role === 'admin' ? 'user' : 'admin';
    const action = nextRole === 'admin' ? 'promover' : 'remover privilegios de';

    if (!confirm(`Confirmar ${action} ${user.username}?`)) {
      return;
    }

    this.apiService.put<any>(`/admin/users/${user.id}/role`, { role: nextRole }).subscribe({
      next: () => {
        user.role = nextRole;
        this.actionMessage = 'Papel atualizado com sucesso.';
      },
      error: (error) => {
        this.error = error.error?.error || 'Nao foi possivel atualizar o papel do utilizador.';
      }
    });
  }

  deleteUser(user: any): void {
    if (!confirm(`Eliminar definitivamente ${user.username}? Esta acao nao pode ser revertida.`)) {
      return;
    }

    this.apiService.delete<any>(`/admin/users/${user.id}`).subscribe({
      next: () => {
        this.users = this.users.filter(existing => existing.id !== user.id);
        this.actionMessage = 'Utilizador eliminado com sucesso.';
      },
      error: (error) => {
        this.error = error.error?.error || 'Nao foi possivel eliminar o utilizador.';
      }
    });
  }
}
