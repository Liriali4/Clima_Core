import { Pipe, PipeTransform } from '@angular/core';

@Pipe({ name: 'adminCount' })
export class AdminCountPipe implements PipeTransform {
  transform(users: any[]): number {
    if (!users) return 0;
    return users.filter(u => u.role === 'admin').length;
  }
}
