// Prueba de carga del listado de equipos con sesión iniciada.
// Uso: k6 run -e URL_BASE=http://localhost:8080 -e DEMO_PASSWORD=... tests/carga/equipos.js
import http from 'k6/http';
import { check, fail } from 'k6';

const URL_BASE = __ENV.URL_BASE || 'http://localhost:8080';

export const options = {
    scenarios: {
        listado: { executor: 'constant-vus', vus: 10, duration: '30s' },
    },
    thresholds: {
        http_req_failed: ['rate<0.01'],
        'http_req_duration{endpoint:listado}': ['p(95)<500'],
        // Sin límites propios: solo para que aparezcan en el resumen
        'http_reqs{endpoint:listado}': ['count>0'],
    },
    summaryTrendStats: ['avg', 'med', 'p(95)', 'p(99)', 'max'],
};

export function setup() {
    const formulario = http.get(`${URL_BASE}/login`);
    const respuesta = http.post(`${URL_BASE}/login`, {
        _token: formulario.html().find('input[name=_token]').first().attr('value'),
        email: __ENV.DEMO_CORREO || 'demo@aca-cun.test',
        password: __ENV.DEMO_PASSWORD,
    });

    if (!respuesta.url.endsWith('/dashboard')) {
        fail(`No se pudo iniciar sesión: terminó en ${respuesta.url}`);
    }

    const cookies = http.cookieJar().cookiesForURL(URL_BASE);

    return Object.fromEntries(Object.entries(cookies).map(([nombre, valores]) => [nombre, valores[0]]));
}

export default function (cookies) {
    const respuesta = http.get(`${URL_BASE}/equipos`, { cookies, redirects: 0, tags: { endpoint: 'listado' } });

    check(respuesta, {
        'responde 200': (r) => r.status === 200,
        'muestra el inventario': (r) => r.body.includes('Inventario de equipos'),
    });
}

export function handleSummary(datos) {
    const m = datos.metrics;
    const latencia = m['http_req_duration{endpoint:listado}'].values;
    const tabla = [
        '| Métrica | Resultado |',
        '|---|---|',
        `| Solicitudes | ${m['http_reqs{endpoint:listado}'].values.count} |`,
        `| Solicitudes por segundo | ${m['http_reqs{endpoint:listado}'].values.rate.toFixed(1)} |`,
        `| Latencia promedio | ${latencia.avg.toFixed(1)} ms |`,
        `| Latencia p95 | ${latencia['p(95)'].toFixed(1)} ms |`,
        `| Latencia p99 | ${latencia['p(99)'].toFixed(1)} ms |`,
        `| Errores | ${(m.http_req_failed.values.rate * 100).toFixed(2)} % |`,
        '',
    ].join('\n');

    return { stdout: tabla, 'reportes/carga.md': tabla, 'reportes/carga.json': JSON.stringify(datos, null, 2) };
}
