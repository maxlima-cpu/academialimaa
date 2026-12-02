const { neon } = require('@neondatabase/serverless');
module.exports = async (req, res) => {
  if (req.method !== 'POST') { res.setHeader('Allow','POST'); return res.status(405).send('Utiliza el formulario de contacto.'); }
  const body = typeof req.body === 'string' ? Object.fromEntries(new URLSearchParams(req.body)) : (req.body || {});
  const [nombres,direction,correo,comentarios] = ['nombres','direction','correo','comentarios'].map(k => typeof body[k] === 'string' ? body[k].trim() : '');
  res.setHeader('Content-Type','text/html; charset=utf-8');
  if (!nombres || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(correo) || nombres.length > 150 || direction.length > 200 || correo.length > 150 || comentarios.length > 10000) return res.status(400).send('<script>alert("Revisa los datos del formulario");location.href="/contactos.html";</script>');
  try {
    const url = process.env.DATABASE_URL || process.env.STORAGE_URL || process.env.POSTGRES_URL;
    if (!url) throw new Error('Falta la variable DATABASE_URL de Neon');
    const sql = neon(url);
    await sql`INSERT INTO datos (nombres, direction, correo, comentarios) VALUES (${nombres}, ${direction}, ${correo}, ${comentarios})`;
    return res.status(200).send('<script>alert("Datos enviados correctamente");location.href="/index.html";</script>');
  } catch (err) {
    console.error('Error contacto Neon:', err.code || '', err.message);
    return res.status(500).send('<script>alert("No se pudo guardar el formulario. Revisa los registros de Vercel.");location.href="/contactos.html";</script>');
  }
};
