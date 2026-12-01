import http from 'k6/http';
import { check, sleep } from 'k6';

const baseUrl = __ENV.BASE_URL || 'http://127.0.0.1:8000';

export const options = {
    vus: Number(__ENV.VUS || 10),
    duration: __ENV.DURATION || '30s',
    thresholds: {
        http_req_failed: ['rate<0.01'],
        http_req_duration: ['p(95)<1000'],
    },
};

export function setup() {
    const response = http.post(
        `${baseUrl}/api/auth/login`,
        JSON.stringify({ email: __ENV.E2E_EMAIL || 'admin@admin.com', password: __ENV.E2E_PASSWORD || 'password' }),
        { headers: { 'Content-Type': 'application/json' } },
    );

    check(response, {
        'performance test account can authenticate': (item) => item.status === 200 && Boolean(item.json('access_token')),
    });

    return { token: response.json('access_token') };
}

export default function ({ token }) {
    const headers = { Authorization: `Bearer ${token}` };
    const paths = ['/up', '/api/plans', '/api/trials?per_page=20', '/api/trials/NCT00000001'];

    for (const path of paths) {
        const response = http.get(`${baseUrl}${path}`, { headers, tags: { endpoint: path } });
        check(response, {
            [`${path} responds successfully`]: (item) => item.status >= 200 && item.status < 300,
        });
    }

    sleep(1);
}
