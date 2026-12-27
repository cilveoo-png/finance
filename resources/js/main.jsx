import { useEffect, useState } from 'react';
import { createRoot } from 'react-dom/client';
import { BrowserRouter, Routes, Route, Link, Navigate, useParams } from 'react-router-dom';
import Dashboard, { Ops, money } from './Dashboard';
import { api } from './api';
import '../css/app.css';

function Auth({ onLogin }) {
  const [reg, setReg] = useState(false);
  const [error, setError] = useState('');
  const submit = async (e) => {
    e.preventDefault();
    try { onLogin(await api(reg ? 'register' : 'login', 'POST', Object.fromEntries(new FormData(e.target)))); }
    catch (err) { setError(err.message); }
  };
  return (
    <form onSubmit={submit} className="auth">
      <h1>{reg ? 'Регистрация' : 'Вход'}</h1>
      {reg && <input name="name" placeholder="Имя" required />}
      <input name="email" type="email" placeholder="Email" required />
      <input name="password" type="password" placeholder="Пароль (от 8 символов)" required />
      <button>{reg ? 'Зарегистрироваться' : 'Войти'}</button>
      <p role="alert">{error}</p>
      <button type="button" onClick={() => setReg(!reg)}>{reg ? 'Уже есть аккаунт' : 'Создать аккаунт'}</button>
    </form>
  );
}

function AccountPage() {
  const { slug } = useParams();
  const [a, setA] = useState(null);
  const [error, setError] = useState('');
  useEffect(() => { api('accounts/' + slug).then(setA).catch((e) => setError(e.message)); }, [slug]);
  return a ? <><h1>{a.name}, {a.bank}: {money(a.balance)}</h1><Ops list={a.transactions} /></> : <p>{error || 'Загрузка…'}</p>;
}

function Admin() {
  const [d, setD] = useState(null);
  const [error, setError] = useState('');
  const load = () => api('admin').then(setD);
  const act = (p) => p.then(load).catch((e) => setError(e.message));
  useEffect(() => { act(Promise.resolve()); }, []);
  if (!d) return <p>{error || 'Загрузка…'}</p>;
  return (
    <>
      <p>Пользователей: {d.stats.users}, счетов: {d.stats.accounts}, операций: {d.stats.transactions}</p>
      <p role="alert">{error}</p>
      <table><tbody>{d.users.map((u) => (
        <tr key={u.id}>
          <td>{u.name}</td><td>{u.email}</td><td>счетов: {u.accounts_count}</td><td>{u.is_admin ? 'админ' : 'менеджер'}</td>
          <td><button onClick={() => act(api('admin/users/' + u.id, 'PATCH'))}>Сменить роль</button>
          <button onClick={() => confirm('Удалить пользователя?') && act(api('admin/users/' + u.id, 'DELETE'))}>Удалить</button></td>
        </tr>
      ))}</tbody></table>
    </>
  );
}

function App() {
  const [user, setUser] = useState(undefined);
  useEffect(() => { api('me').then(setUser).catch(() => setUser(null)); }, []);
  if (user === undefined) return null;
  if (!user) return <Auth onLogin={setUser} />;
  return (
    <BrowserRouter>
      <nav>
        <Link to="/dashboard">Дашборд</Link>
        {user.is_admin && <Link to="/admin">Админ-панель</Link>}
        <button onClick={() => api('logout', 'POST').then(() => location.assign('/'))}>Выйти ({user.name})</button>
      </nav>
      <Routes>
        <Route path="/dashboard" element={<Dashboard />} />
        <Route path="/accounts/:slug" element={<AccountPage />} />
        {user.is_admin && <Route path="/admin" element={<Admin />} />}
        <Route path="*" element={<Navigate to="/dashboard" replace />} />
      </Routes>
    </BrowserRouter>
  );
}
createRoot(document.getElementById('root')).render(<App />);
