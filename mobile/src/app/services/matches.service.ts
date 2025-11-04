import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';
import { environment } from '../../environments/environment';

export interface Match {
  id: number;
  home_team: string;
  away_team: string;
  home_goals: number | null;
  away_goals: number | null;
}

@Injectable({ providedIn: 'root' })
export class MatchesService {
  private baseUrl = environment.apiUrl;

  constructor(private http: HttpClient) {}

  getMatches(): Observable<Match[]> {
    return this.http.get<Match[]>(`${this.baseUrl}/matches`);
  }

  reportResult(id: number, home_score: number, away_score: number) {
    return this.http.post(`${this.baseUrl}/matches/${id}/result`, {
      home_score,
      away_score,
    });
  }
}
