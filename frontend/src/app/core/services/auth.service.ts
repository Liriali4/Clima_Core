import { Injectable } from '@angular/core';
import { ApiService } from './api.service';
import { BehaviorSubject, Observable } from 'rxjs';
import { tap } from 'rxjs/operators';

export interface LoginRequest {
  email: string;
  password: string;
}

export interface RegisterRequest {
  username: string;
  email: string;
  password: string;
}

export interface AuthResponse {
  success: boolean;
  message?: string;
  data: {
    token: string;
    user: any;
  };
}

@Injectable({
  providedIn: 'root'
})
export class AuthService {
  private currentUserSubject = new BehaviorSubject<any>(this.readUser());
  currentUser$ = this.currentUserSubject.asObservable();

  constructor(private apiService: ApiService) { }

  login(credentials: LoginRequest): Observable<AuthResponse> {
    return this.apiService.post<AuthResponse>('/login', credentials).pipe(
      tap(response => {
        if (response.data && response.data.token) {
          this.persistSession(response.data.token, response.data.user);
        }
      })
    );
  }

  changePassword(data: { currentPassword: string; newPassword: string }): Observable<any> {
    return this.apiService.post<any>('/auth/change-password', data);
  }

  register(userData: RegisterRequest): Observable<AuthResponse> {
    return this.apiService.post<AuthResponse>('/register', userData).pipe(
      tap(response => {
        if (response.data && response.data.token) {
          this.persistSession(response.data.token, response.data.user);
        }
      })
    );
  }

  refreshProfile(): Observable<any> {
    return this.apiService.get<any>('/user').pipe(
      tap(response => {
        if (response.success && response.data) {
          this.persistUser(response.data);
        }
      })
    );
  }

  updateProfile(data: { preferred_language?: string; preferred_theme?: string; avatar_url?: string | null }): Observable<any> {
    return this.apiService.put<any>('/user', data).pipe(
      tap(response => {
        if (response.success && response.data) {
          this.persistUser(response.data);
        }
      })
    );
  }

  logout(): void {
    localStorage.removeItem('token');
    localStorage.removeItem('user');
    this.currentUserSubject.next(null);
  }

  isAuthenticated(): boolean {
    const token = localStorage.getItem('token');
    if (!token || this.isTokenExpired(token)) {
      this.logout();
      return false;
    }
    return true;
  }

  getToken(): string | null {
    return localStorage.getItem('token');
  }

  getUser(): any {
    return this.currentUserSubject.value;
  }

  private persistSession(token: string, user: any): void {
    localStorage.setItem('token', token);
    this.persistUser(user);
  }

  private persistUser(user: any): void {
    localStorage.setItem('user', JSON.stringify(user));
    this.currentUserSubject.next(user);
  }

  private readUser(): any {
    const user = localStorage.getItem('user');
    if (!user) {
      return null;
    }

    try {
      return JSON.parse(user);
    } catch {
      localStorage.removeItem('user');
      return null;
    }
  }

  private isTokenExpired(token: string): boolean {
    try {
      const payload = JSON.parse(atob(token.split('.')[1]));
      return payload.exp && payload.exp * 1000 <= Date.now();
    } catch {
      return true;
    }
  }
}
