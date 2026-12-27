// AJAX-обёртка над fetch с CSRF-защитой
export async function api(url, method = 'GET', body) {
  const token = document.cookie.match(/XSRF-TOKEN=([^;]+)/)?.[1] ?? '';
  const res = await fetch('/api/' + url, {
    method,
    headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-XSRF-TOKEN': decodeURIComponent(token) },
    body: body && JSON.stringify(body),
  });
  if (res.status === 204) return null;
  const data = await res.json();
  if (!res.ok) throw new Error(data.message || 'Ошибка сервера');
  return data;
}
