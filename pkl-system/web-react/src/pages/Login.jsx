import { useState } from 'react';
import { useNavigate, Link } from 'react-router-dom';
import axios from 'axios';
import { LogIn, Info } from 'lucide-react';

export default function Login() {
  const [username, setUsername] = useState('');
  const [password, setPassword] = useState('');
  const [error, setError] = useState('');
  const [loading, setLoading] = useState(false);
  const navigate = useNavigate();

  const handleLogin = async (e) => {
    e.preventDefault();
    setLoading(true);
    setError('');
    try {
      const res = await axios.post('http://localhost:5000/api/login', { username, password });
      localStorage.setItem('token', res.data.token);
      localStorage.setItem('user', JSON.stringify(res.data.user));

      if (res.data.user.role === 'guru') {
        navigate('/dashboard');
      } else {
        navigate('/siswa');
      }
    } catch (err) {
      setError(err.response?.data?.message || 'Gagal terhubung ke server');
      setLoading(false);
    }
  };

  return (
    <div style={{ display: 'flex', height: '100vh', alignItems: 'center', justifyContent: 'center', background: 'linear-gradient(135deg, #4F46E5 0%, #10B981 100%)' }}>
      <div className="card animate-fade-in" style={{ width: '100%', maxWidth: '420px', margin: '20px' }}>
        
        <div className="text-center" style={{ marginBottom: '2rem' }}>
          <div style={{ background: '#EEF2FF', width: '60px', height: '60px', borderRadius: '50%', display: 'flex', alignItems: 'center', justifyContent: 'center', margin: '0 auto 1rem', color: '#4F46E5' }}>
            <LogIn size={32} />
          </div>
          <h2 style={{ fontSize: '1.75rem', marginBottom: '0.5rem' }}>Portal PKL</h2>
          <p className="text-muted">Sistem Monitoring Magang Terpadu</p>
        </div>

        {error && (
          <div style={{ background: 'var(--danger-bg)', color: 'var(--danger)', padding: '0.75rem', borderRadius: '8px', marginBottom: '1.5rem', fontSize: '0.875rem', border: '1px solid #FCA5A5' }}>
            {error}
          </div>
        )}

        <form onSubmit={handleLogin}>
          <div className="input-group">
            <label>Username</label>
            <input type="text" className="input" placeholder="Masukkan username Anda" value={username} onChange={(e) => setUsername(e.target.value)} required />
          </div>
          <div className="input-group">
            <label>Password</label>
            <input type="password" className="input" placeholder="••••••••" value={password} onChange={(e) => setPassword(e.target.value)} required />
          </div>
          <button type="submit" className="btn" disabled={loading} style={{ marginTop: '0.5rem' }}>
            {loading ? 'Memproses...' : 'Masuk'}
          </button>
        </form>

        <div className="text-center" style={{ marginTop: '1rem' }}>
          <Link to="/register" style={{ color: 'var(--primary)', fontWeight: 600, textDecoration: 'none' }}>
            Belum punya akun? Daftar di sini →
          </Link>
        </div>

        <div style={{ marginTop: '1.5rem', padding: '1rem', background: '#F8FAFC', borderRadius: '8px', border: '1px dashed #CBD5E1' }}>
          <div style={{ display: 'flex', alignItems: 'flex-start', gap: '10px' }}>
            <Info size={18} color="#4F46E5" style={{ flexShrink: 0, marginTop: '2px' }} />
            <div style={{ fontSize: '0.8rem', color: '#64748B', lineHeight: 1.6 }}>
              <strong style={{ color: '#1E293B' }}>Akun Demo:</strong><br/>
              Guru → <strong>guru</strong> / 123456<br/>
              Siswa → <strong>rianti</strong> / <strong>azuan</strong> / <strong>wahyu</strong> / <strong>difki</strong> / <strong>firras</strong> / <strong>rayhan</strong> (pw: 123456)
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}
