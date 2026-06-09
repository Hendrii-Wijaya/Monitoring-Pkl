import { useState } from 'react';
import { useNavigate, Link } from 'react-router-dom';
import axios from 'axios';
import { UserPlus } from 'lucide-react';

export default function Register() {
  const navigate = useNavigate();
  const [form, setForm] = useState({ name: '', username: '', password: '', jurusan: '', company_name: '', address: '' });
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');

  const handleChange = (e) => setForm({ ...form, [e.target.name]: e.target.value });

  const handleSubmit = async (e) => {
    e.preventDefault();
    if (!form.name || !form.username || !form.password || !form.jurusan || !form.company_name || !form.address) {
      setError('Harap lengkapi semua data!');
      return;
    }
    setLoading(true);
    setError('');
    try {
      await axios.post('http://localhost:5000/api/register', form);
      alert('✅ Akun berhasil dibuat! Silakan login.');
      navigate('/login');
    } catch (err) {
      setError(err.response?.data?.message || 'Gagal mendaftar');
      setLoading(false);
    }
  };

  return (
    <div style={{ display: 'flex', minHeight: '100vh', alignItems: 'center', justifyContent: 'center', background: 'linear-gradient(135deg, #10B981 0%, #4F46E5 100%)' }}>
      <div className="card animate-fade-in" style={{ width: '100%', maxWidth: '500px', margin: '20px' }}>

        <div className="text-center" style={{ marginBottom: '1.5rem' }}>
          <div style={{ background: '#D1FAE5', width: '60px', height: '60px', borderRadius: '50%', display: 'flex', alignItems: 'center', justifyContent: 'center', margin: '0 auto 1rem', color: '#10B981' }}>
            <UserPlus size={32} />
          </div>
          <h2 style={{ fontSize: '1.5rem', marginBottom: '0.5rem' }}>Daftar Akun Siswa Baru</h2>
          <p className="text-muted text-sm">Isi semua data di bawah untuk mendaftar</p>
        </div>

        {error && (
          <div style={{ background: 'var(--danger-bg)', color: 'var(--danger)', padding: '0.75rem', borderRadius: '8px', marginBottom: '1rem', fontSize: '0.875rem' }}>{error}</div>
        )}

        <form onSubmit={handleSubmit}>
          <p style={{ fontWeight: 600, marginBottom: '0.75rem', color: 'var(--primary)' }}>📋 Data Diri</p>
          <div className="input-group"><label>Nama Lengkap</label><input className="input" name="name" placeholder="Contoh: Andi Pratama" value={form.name} onChange={handleChange} required /></div>
          <div className="input-group"><label>Username (huruf kecil, tanpa spasi)</label><input className="input" name="username" placeholder="Contoh: andi" value={form.username} onChange={handleChange} required /></div>
          <div style={{ display: 'grid', gridTemplateColumns: '1fr 1fr', gap: '1rem' }}>
            <div className="input-group"><label>Password</label><input className="input" name="password" type="password" placeholder="••••••" value={form.password} onChange={handleChange} required /></div>
            <div className="input-group"><label>Jurusan</label><input className="input" name="jurusan" placeholder="Contoh: TKJ" value={form.jurusan} onChange={handleChange} required /></div>
          </div>

          <p style={{ fontWeight: 600, marginBottom: '0.75rem', marginTop: '0.5rem', color: 'var(--primary)' }}>🏢 Data Tempat Magang</p>
          <div className="input-group"><label>Nama Perusahaan / Instansi</label><input className="input" name="company_name" placeholder="Contoh: CV Maju Jaya" value={form.company_name} onChange={handleChange} required /></div>
          <div className="input-group"><label>Alamat Lengkap</label><textarea className="input" name="address" placeholder="Contoh: Jl. Kartini No.2, Tuban" rows="2" value={form.address} onChange={handleChange} required style={{ resize: 'vertical' }} /></div>

          <button type="submit" className="btn" disabled={loading} style={{ marginTop: '0.5rem', background: '#10B981' }}>
            {loading ? 'Memproses...' : 'DAFTAR SEKARANG'}
          </button>
        </form>

        <div className="text-center" style={{ marginTop: '1rem' }}>
          <Link to="/login" style={{ color: 'var(--primary)', fontWeight: 600, textDecoration: 'none' }}>
            ← Sudah punya akun? Kembali ke Login
          </Link>
        </div>
      </div>
    </div>
  );
}
