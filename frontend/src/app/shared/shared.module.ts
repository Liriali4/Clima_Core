import { NgModule } from '@angular/core';
import { CommonModule } from '@angular/common';
import { TranslatePipe } from './pipes/translate.pipe';
import { AdminCountPipe } from './pipes/admin-count.pipe';

@NgModule({
  declarations: [
    TranslatePipe,
    AdminCountPipe
  ],
  imports: [CommonModule],
  exports: [
    TranslatePipe,
    AdminCountPipe
  ]
})
export class SharedModule { }
