// Lasttest der Startseite. In der CI gegen die frisch installierte Testseite (BASE_URL, P95 und EXPECT aus dem Workflow);
// gegen Staging mit BASE_URL=$STAGING_URL und den strengeren Vorgaben unten.
import http from 'k6/http';
import { check, sleep } from 'k6';

export const options = {
  vus: 10,
  duration: '2m',
  thresholds: {
    http_req_failed: ['rate<0.01'],
    http_req_duration: [`p(95)<${__ENV.P95 || 800}`],
    checks: ['rate>0.99'],
  },
};

const BASE = __ENV.BASE_URL;

export default function () {
  const res = http.get(`${BASE}/`);
  check(res, {
    'Status 200': (r) => r.status === 200,
    'Page has the expected content': (r) => !__ENV.EXPECT || r.body.includes(__ENV.EXPECT),
  });
  sleep(1);
}
