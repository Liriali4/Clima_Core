import { NgModule } from '@angular/core';
import { BrowserModule } from '@angular/platform-browser';
import { ReactiveFormsModule, FormsModule } from '@angular/forms';
import { HttpClientModule, HTTP_INTERCEPTORS } from '@angular/common/http';

import { AppRoutingModule } from './app-routing.module';
import { AppComponent } from './app.component';
import { NavbarComponent } from './shared/components/navbar/navbar.component';
import { LayoutComponent } from './shared/components/layout/layout.component';
import { AuthModule } from './features/auth/auth.module';
import { DashboardComponent } from './features/dashboard/dashboard.component';
import { WeatherComponent } from './features/weather/weather.component';
import { FavoritesComponent } from './features/favorites/favorites.component';
import { HistoryComponent } from './features/history/history.component';
import { LandingComponent } from './features/landing/landing.component';
import { AuthInterceptor } from './core/interceptors/auth.interceptor';
import { SharedModule } from './shared/shared.module';
import { AdminComponent } from './features/admin/admin.component';
import { ProfileComponent } from './features/profile/profile.component';
import { ReportsComponent } from './features/reports/reports.component';

@NgModule({
  declarations: [
    AppComponent,
    NavbarComponent,
    LayoutComponent,
    DashboardComponent,
    WeatherComponent,
    FavoritesComponent,
    HistoryComponent,
    LandingComponent,
    AdminComponent,
    ProfileComponent,
    ReportsComponent
  ],
  imports: [
    BrowserModule,
    AppRoutingModule,
    ReactiveFormsModule,
    FormsModule,
    HttpClientModule,
    AuthModule,
    SharedModule
  ],
  providers: [
    {
      provide: HTTP_INTERCEPTORS,
      useClass: AuthInterceptor,
      multi: true
    }
  ],
  bootstrap: [AppComponent]
})
export class AppModule { }