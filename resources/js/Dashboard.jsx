import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import GridLayout, { WidthProvider } from 'react-grid-layout';
import { ResponsiveContainer, LineChart, Line, BarChart, Bar, PieChart, Pie, Cell, XAxis, YAxis, Tooltip, Legend } from 'recharts';
import 'react-grid-layout/css/styles.css';
import 'react-resizable/css/styles.css';
import { api } from './api';

const Grid = WidthProvider(GridLayout);
const COLORS = ['#1f6f8b', '#c2571a', '#5b8c3e', '#7b4fa3', '#b38b00'];
export const money = (v) => v.toLocaleString('ru-RU', { minimumFractionDigits: 2 }) + ' RUB';
export const Ops = ({ list }) => (
  <ul>{list.map((t) => <li key={t.id}><span>{t.date} {t.category}</span><b className={t.amount > 0 ? 'plus' : ''}>{money(t.amount)}</b></li>)}</ul>
);

export default function Dashboard() {
  const [data, setData] = useState(null);
  const [status, setStatus] = useState('');
  const load = () => api('dashboard').then(setData).catch((e) => setStatus(e.message));
  useEffect(() => { load(); }, []);
  if (!data) return <p>{status || 'Загрузка…'}</p>;

  const card = (title, a, bank) => <><p>{bank}</p><h2>{money(a.balance)}</h2><Ops list={a.recent} /></>;
  const series = (C, S) => (
    <ResponsiveContainer><C data={data.monthly}><XAxis dataKey="month" /><YAxis /><Tooltip /><Legend />
      <S dataKey="income" name="Доход" stroke="#5b8c3e" fill="#5b8c3e" />
      <S dataKey="expense" name="Расход" stroke="#c2571a" fill="#c2571a" />
    </C></ResponsiveContainer>
  );
  const widgets = [
    { i: 'total', title: 'Все счета', w: 4, h: 7, body: card('', data.total, 'Объединённый') },
    ...data.accounts.map((a) => ({ i: 'account-' + a.id, title: <Link to={'/accounts/' + a.slug}>{a.name}</Link>, w: 4, h: 7, body: card('', a, a.bank) })),
    { i: 'line', title: 'Динамика', w: 6, h: 8, body: series(LineChart, Line) },
    { i: 'bar', title: 'По месяцам', w: 6, h: 8, body: series(BarChart, Bar) },
    { i: 'pie', title: 'Расходы по категориям', w: 6, h: 8, body: (
      <ResponsiveContainer><PieChart><Pie data={data.categories} dataKey="value" nameKey="name">
        {data.categories.map((c, n) => <Cell key={c.name} fill={COLORS[n % COLORS.length]} />)}
      </Pie><Tooltip /><Legend /></PieChart></ResponsiveContainer>) },
  ];
  // Сохранённая позиция важнее позиции по умолчанию; новые виджеты получают дефолт
  const layout = widgets.map(({ i, w, h }, n) => ({
    i, w, h, x: (n * w) % 12, y: n * 8, minW: 3, minH: 5,
    ...data.layout.find((s) => s.i === i),
  }));

  const save = async (next) => {
    const clean = next.map(({ i, x, y, w, h }) => ({ i, x, y, w, h }));
    setData((d) => ({ ...d, layout: clean }));
    setStatus('Сохранение…');
    try { await api('layout', 'PUT', { layout: clean }); setStatus('Раскладка сохранена'); }
    catch (e) { setStatus(e.message); }
  };

  return (
    <>
      <button onClick={() => api('demo', 'POST').then(load).catch((e) => setStatus(e.message))}>Добавить тестовые операции</button>
      <span role="status"> {status}</span>
      <Grid layout={layout} cols={12} rowHeight={35} draggableHandle=".handle" onDragStop={save} onResizeStop={save}>
        {widgets.map((w) => <section key={w.i}><header className="handle">⠿ {w.title}</header><div className="body">{w.body}</div></section>)}
      </Grid>
    </>
  );
}
