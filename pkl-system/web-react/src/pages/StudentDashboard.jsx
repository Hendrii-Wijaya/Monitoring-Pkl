import { useEffect, useState, useRef } from 'react';
import { useNavigate } from 'react-router-dom';
import axios from 'axios';
import { LogOut, Fingerprint, FileText, MapPin, Clock, CheckCircle, Send, Camera, AlertCircle, Building2 } from 'lucide-react';

export default function StudentDashboard() {
  const navigate = useNavigate();
  const [user, setUser] = useState(null);
  const [activeTab, setActiveTab] = useState('absen');
  const [profile, setProfile] = useState(null);

  // Absen
  const [attendances, setAttendances] = useState([]);
  const [absenLoading, setAbsenLoading] = useState(false);

  // Jurnal
  const [journals, setJournals] = useState([]);
  const [activity, setActivity] = useState('');
  const [photo, setPhoto] = useState(null);
  const [photoPreview, setPhotoPreview] = useState(null);
  const [jurnalLoading, setJurnalLoading] = useState(false);
  const fileRef = useRef(null);

  // Profil Setup
  const [profileForm, setProfileForm] = useState({ jurusan: '', company_name: '', address: '' });
  const [profilLoading, setProfilLoading] = useState(false);

  useEffect(() => {
    const token = localStorage.getItem('token');
    const userData = localStorage.getItem('user');
    if (!token) { navigate('/login'); return; }
    setUser(JSON.parse(userData));
    fetchProfile();
    fetchAttendances();
    fetchJournals();
  }, [navigate]);

  const getToken = () => `Bearer ${localStorage.getItem('token')}`;

  const fetchProfile = async () => {
    try {
      const res = await axios.get('http://localhost:5000/api/profile', { headers: { Authorization: getToken() } });
      setProfile(res.data);
      if (res.data.internship) {
        setProfileForm({
          jurusan: res.data.jurusan || '',
          company_name: res.data.internship.company_name || '',
          address: res.data.internship.address || '',
        });
      }
    } catch (err) {
      if (err.response?.status === 401) navigate('/login');
    }
  };

  const fetchAttendances = async () => {
    try {
      const res = await axios.get('http://localhost:5000/api/attendance', { headers: { Authorization: getToken() } });
      setAttendances(res.data);
    } catch (_) {}
  };

  const fetchJournals = async () => {
    try {
      const res = await axios.get('http://localhost:5000/api/journals', { headers: { Authorization: getToken() } });
      setJournals(res.data);
    } catch (_) {}
  };

  const handleCheckIn = async () => {
    if (!profile?.isProfileComplete) {
      alert('⚠️ Lengkapi profil magang Anda terlebih dahulu di tab Profil!');
      setActiveTab('profil');
      return;
    }
    setAbsenLoading(true);
    try {
      await axios.post('http://localhost:5000/api/attendance/checkin', {}, { headers: { Authorization: getToken() } });
      alert('✅ Absen berhasil terkirim!');
      fetchAttendances();
    } catch (err) {
      alert(err.response?.data?.message || 'Gagal absen');
    } finally {
      setAbsenLoading(false);
    }
  };

  const handleJournal = async (e) => {
    e.preventDefault();
    if (!activity.trim()) { alert('Harap isi kegiatan hari ini!'); return; }
    setJurnalLoading(true);
    try {
      const formData = new FormData();
      formData.append('activity', activity);
      if (photo) formData.append('photo', photo);

      await axios.post('http://localhost:5000/api/journals', formData, {
        headers: { Authorization: getToken(), 'Content-Type': 'multipart/form-data' }
      });
      alert('✅ Jurnal berhasil dikirim!');
      setActivity('');
      setPhoto(null);
      setPhotoPreview(null);
      fetchJournals();
    } catch (err) {
      alert('Gagal mengirim jurnal');
    } finally {
      setJurnalLoading(false);
    }
  };

  const handlePhotoChange = (e) => {
    const file = e.target.files[0];
    if (file) {
      setPhoto(file);
      setPhotoPreview(URL.createObjectURL(file));
    }
  };

  const handleProfileSave = async (e) => {
    e.preventDefault();
    if (!profileForm.jurusan || !profileForm.company_name || !profileForm.address) {
      alert('Harap lengkapi semua data!');
      return;
    }
    setProfilLoading(true);
    try {
      await axios.post('http://localhost:5000/api/profile/setup', profileForm, { headers: { Authorization: getToken() } });
      alert('✅ Data profil berhasil disimpan!');
      fetchProfile();
    } catch (err) {
      alert('Gagal menyimpan profil');
    } finally {
      setProfilLoading(false);
    }
  };

  const handleLogout = () => {
    localStorage.clear();
    navigate('/login');
  };

  const tabs = [
    { id: 'absen', label: 'Absensi', icon: <Fingerprint size={18} /> },
    { id: 'jurnal', label: 'Jurnal', icon: <FileText size={18} /> },
    { id: 'profil', label: 'Profil', icon: <Building2 size={18} /> },
  ];

  return (
    <div style={{ minHeight: '100vh', background: 'var(--background)', display: 'flex', flexDirection: 'column' }}>
      {/* Header */}
      <header style={{ background: 'white', borderBottom: '1px solid var(--border)', padding: '1rem 2rem', position: 'sticky', top: 0, zIndex: 10 }}>
        <div style={{ maxWidth: '900px', margin: '0 auto', display: 'flex', justifyContent: 'space-between', alignItems: 'center' }}>
          <div>
            <h1 style={{ fontSize: '1.25rem', margin: 0 }}>Halo, {user?.name || 'Siswa'}! 👋</h1>
            <p className="text-muted text-sm" style={{ margin: 0 }}>Portal Magang Siswa</p>
          </div>
          <button onClick={handleLogout} className="btn btn-danger" style={{ width: 'auto', padding: '0.5rem 1rem', display: 'flex', gap: '6px', alignItems: 'center' }}>
            <LogOut size={16} /> Keluar
          </button>
        </div>
      </header>

      {/* Tabs */}
      <div style={{ background: 'white', borderBottom: '1px solid var(--border)', position: 'sticky', top: '65px', zIndex: 9 }}>
        <div style={{ maxWidth: '900px', margin: '0 auto', display: 'flex', gap: '0' }}>
          {tabs.map(tab => (
            <button key={tab.id} onClick={() => setActiveTab(tab.id)}
              style={{
                flex: 1, padding: '1rem', border: 'none', background: 'transparent', cursor: 'pointer',
                borderBottom: activeTab === tab.id ? '3px solid var(--primary)' : '3px solid transparent',
                color: activeTab === tab.id ? 'var(--primary)' : 'var(--text-muted)',
                fontWeight: activeTab === tab.id ? 700 : 500,
                display: 'flex', alignItems: 'center', justifyContent: 'center', gap: '8px',
                fontFamily: 'inherit', fontSize: '0.95rem', transition: 'all 0.2s ease',
              }}>
              {tab.icon} {tab.label}
            </button>
          ))}
        </div>
      </div>

      {/* Content */}
      <main style={{ flex: 1, padding: '2rem', maxWidth: '900px', margin: '0 auto', width: '100%' }}>

        {/* ====== TAB ABSEN ====== */}
        {activeTab === 'absen' && (
          <div className="animate-fade-in">
            {/* Info Lokasi */}
            {profile?.isProfileComplete && (
              <div className="card" style={{ marginBottom: '1.5rem', display: 'flex', alignItems: 'flex-start', gap: '1rem' }}>
                <div style={{ background: '#EEF2FF', padding: '0.75rem', borderRadius: '10px', color: 'var(--primary)' }}><MapPin size={24} /></div>
                <div>
                  <p className="text-muted text-sm" style={{ margin: '0 0 4px' }}>Lokasi Magang Anda</p>
                  <p style={{ fontWeight: 600, margin: '0 0 2px' }}>{profile?.internship?.company_name}</p>
                  <p className="text-muted text-sm" style={{ margin: 0 }}>{profile?.internship?.address}</p>
                </div>
              </div>
            )}

            {!profile?.isProfileComplete && (
              <div style={{ background: '#FEF3C7', border: '1px solid #FCD34D', padding: '1rem', borderRadius: '12px', marginBottom: '1.5rem', display: 'flex', gap: '10px', alignItems: 'center' }}>
                <AlertCircle size={20} color="#D97706" />
                <span style={{ color: '#92400E', fontSize: '0.9rem' }}>Anda belum melengkapi profil magang. Silakan ke tab <strong>Profil</strong> terlebih dahulu.</span>
              </div>
            )}

            {/* Tombol Absen */}
            <div className="card" style={{ textAlign: 'center', padding: '3rem 2rem', marginBottom: '2rem' }}>
              <button onClick={handleCheckIn} disabled={absenLoading}
                style={{
                  width: '180px', height: '180px', borderRadius: '50%', border: 'none', cursor: 'pointer',
                  background: 'linear-gradient(135deg, #4F46E5, #7C3AED)',
                  color: 'white', fontSize: '1.1rem', fontWeight: 700, fontFamily: 'inherit',
                  boxShadow: '0 10px 30px rgba(79, 70, 229, 0.4)',
                  display: 'inline-flex', flexDirection: 'column', alignItems: 'center', justifyContent: 'center', gap: '8px',
                  transition: 'transform 0.2s ease',
                }}
                onMouseOver={(e) => e.currentTarget.style.transform = 'scale(1.05)'}
                onMouseOut={(e) => e.currentTarget.style.transform = 'scale(1)'}
              >
                {absenLoading ? 'Mengirim...' : <><Fingerprint size={48} /><span>KIRIM ABSEN</span></>}
              </button>
              <p className="text-muted text-sm" style={{ marginTop: '1rem' }}>Ketuk tombol untuk mengirim absensi hari ini</p>
            </div>

            {/* Riwayat */}
            <h3 style={{ marginBottom: '1rem', display: 'flex', alignItems: 'center', gap: '8px' }}><Clock size={20} color="var(--primary)" /> Riwayat Absensi</h3>
            <div className="card" style={{ padding: 0 }}>
              <div className="table-wrapper">
                <table>
                  <thead><tr><th>Tipe</th><th>Lokasi</th><th>Status</th><th>Waktu</th></tr></thead>
                  <tbody>
                    {attendances.length === 0 ? (
                      <tr><td colSpan="4" className="text-center text-muted" style={{ padding: '2rem' }}>Belum ada riwayat absensi.</td></tr>
                    ) : (
                      attendances.map(a => (
                        <tr key={a.id}>
                          <td style={{ textTransform: 'capitalize' }}>{a.type === 'check_in' ? 'Masuk' : 'Keluar'}</td>
                          <td className="text-sm">{a.location_address || '-'}</td>
                          <td><span className={`badge ${a.status === 'hadir' ? 'badge-success' : 'badge-danger'}`}>{a.status}</span></td>
                          <td className="text-muted text-sm">{new Date(a.created_at).toLocaleString('id-ID')}</td>
                        </tr>
                      ))
                    )}
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        )}

        {/* ====== TAB JURNAL ====== */}
        {activeTab === 'jurnal' && (
          <div className="animate-fade-in">
            <div className="card" style={{ marginBottom: '2rem' }}>
              <h3 style={{ marginBottom: '1rem', display: 'flex', alignItems: 'center', gap: '8px' }}><FileText size={20} color="var(--primary)" /> Tulis Jurnal Hari Ini</h3>
              <form onSubmit={handleJournal}>
                <div className="input-group">
                  <label>Kegiatan Hari Ini</label>
                  <textarea className="input" rows="4" placeholder="Ceritakan kegiatan magang Anda hari ini..." value={activity} onChange={(e) => setActivity(e.target.value)} style={{ resize: 'vertical' }} required />
                </div>

                <div className="input-group">
                  <label>Foto Dokumentasi (opsional)</label>
                  <input type="file" ref={fileRef} accept="image/*" onChange={handlePhotoChange} style={{ display: 'none' }} />
                  <div onClick={() => fileRef.current.click()}
                    style={{
                      border: '2px dashed var(--border)', borderRadius: '12px', padding: '1.5rem', textAlign: 'center',
                      cursor: 'pointer', background: '#F9FAFB', transition: 'all 0.2s ease',
                    }}
                    onMouseOver={(e) => e.currentTarget.style.borderColor = 'var(--primary)'}
                    onMouseOut={(e) => e.currentTarget.style.borderColor = 'var(--border)'}
                  >
                    {photoPreview ? (
                      <img src={photoPreview} alt="Preview" style={{ maxHeight: '150px', borderRadius: '8px' }} />
                    ) : (
                      <div className="text-muted" style={{ display: 'flex', flexDirection: 'column', alignItems: 'center', gap: '8px' }}>
                        <Camera size={32} />
                        <span>Klik untuk memilih foto</span>
                      </div>
                    )}
                  </div>
                </div>

                <button type="submit" className="btn" disabled={jurnalLoading} style={{ display: 'flex', gap: '8px' }}>
                  {jurnalLoading ? 'Mengirim...' : <><Send size={18} /> Kirim Jurnal</>}
                </button>
              </form>
            </div>

            {/* Riwayat Jurnal */}
            <h3 style={{ marginBottom: '1rem', display: 'flex', alignItems: 'center', gap: '8px' }}><Clock size={20} color="var(--primary)" /> Riwayat Jurnal Saya</h3>
            {journals.length === 0 ? (
              <div className="card text-center text-muted" style={{ padding: '2rem' }}>Belum ada jurnal yang dikirim.</div>
            ) : (
              <div style={{ display: 'grid', gap: '1rem' }}>
                {journals.map(j => (
                  <div key={j.id} className="card" style={{ padding: '1.5rem' }}>
                    <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '0.75rem' }}>
                      <span className="text-muted text-sm">{new Date(j.created_at).toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })}</span>
                      <span className={`badge ${j.status === 'approved' ? 'badge-success' : 'badge-danger'}`}>{j.status}</span>
                    </div>
                    <p style={{ margin: '0 0 0.75rem', lineHeight: 1.6 }}>{j.activity}</p>
                    {j.photo && (
                      <img src={`http://localhost:5000/uploads/${j.photo}`} alt="Foto Jurnal" style={{ width: '100%', maxHeight: '200px', objectFit: 'cover', borderRadius: '8px' }} />
                    )}
                    {j.teacher_comment && (
                      <div style={{ marginTop: '0.75rem', padding: '0.75rem', background: '#F0FDF4', borderRadius: '8px', border: '1px solid #BBF7D0' }}>
                        <p className="text-sm" style={{ margin: 0 }}><strong>💬 Komentar Guru:</strong> {j.teacher_comment}</p>
                      </div>
                    )}
                  </div>
                ))}
              </div>
            )}
          </div>
        )}

        {/* ====== TAB PROFIL ====== */}
        {activeTab === 'profil' && (
          <div className="animate-fade-in">
            <div className="card">
              <h3 style={{ marginBottom: '1.5rem', display: 'flex', alignItems: 'center', gap: '8px' }}><Building2 size={20} color="var(--primary)" /> Data Profil Magang</h3>

              {profile?.isProfileComplete && (
                <div style={{ background: '#D1FAE5', padding: '0.75rem 1rem', borderRadius: '8px', marginBottom: '1.5rem', display: 'flex', alignItems: 'center', gap: '8px' }}>
                  <CheckCircle size={18} color="#10B981" />
                  <span style={{ color: '#065F46', fontSize: '0.875rem', fontWeight: 500 }}>Profil Anda sudah lengkap. Anda bisa memperbarui data di bawah ini kapan saja.</span>
                </div>
              )}

              <form onSubmit={handleProfileSave}>
                <div className="input-group"><label>Jurusan</label><input className="input" placeholder="Contoh: TKJ / RPL / MM" value={profileForm.jurusan} onChange={(e) => setProfileForm({...profileForm, jurusan: e.target.value})} required /></div>
                <div className="input-group"><label>Nama Perusahaan / Instansi</label><input className="input" placeholder="Contoh: CV Maju Jaya" value={profileForm.company_name} onChange={(e) => setProfileForm({...profileForm, company_name: e.target.value})} required /></div>
                <div className="input-group"><label>Alamat Lengkap Perusahaan</label><textarea className="input" rows="3" placeholder="Contoh: Jl. Kartini No.2, Tuban" value={profileForm.address} onChange={(e) => setProfileForm({...profileForm, address: e.target.value})} required style={{ resize: 'vertical' }} /></div>
                <button type="submit" className="btn" disabled={profilLoading} style={{ background: '#10B981' }}>
                  {profilLoading ? 'Menyimpan...' : '💾 Simpan Profil'}
                </button>
              </form>
            </div>
          </div>
        )}
      </main>
    </div>
  );
}
