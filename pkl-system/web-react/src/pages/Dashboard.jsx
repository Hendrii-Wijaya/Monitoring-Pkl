import { useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import axios from 'axios';
import { LogOut, Activity, MapPin, Bot, Send, Users, ShieldCheck, FileText, Image } from 'lucide-react';

export default function Dashboard() {
  const navigate = useNavigate();
  const [activeTab, setActiveTab] = useState('dashboard');
  
  const [attendances, setAttendances] = useState([]);
  const [students, setStudents] = useState([]);
  const [journals, setJournals] = useState([]);
  
  const [chatInput, setChatInput] = useState('');
  const [chatHistory, setChatHistory] = useState([
    { sender: 'bot', text: 'Halo Pak/Bu! Saya asisten virtual PKL. Coba tanya "Berapa siswa magang?" atau "Siapa yang telat hari ini?"' }
  ]);
  const [user, setUser] = useState(null);

  useEffect(() => {
    const token = localStorage.getItem('token');
    const userData = localStorage.getItem('user');
    
    if (!token) {
      navigate('/login');
      return;
    }
    
    setUser(JSON.parse(userData));
    fetchData();
  }, [navigate]);

  const fetchData = async () => {
    const token = localStorage.getItem('token');
    try {
      const [attRes, stuRes, jourRes] = await Promise.all([
        axios.get('http://localhost:5000/api/attendance', { headers: { Authorization: `Bearer ${token}` } }),
        axios.get('http://localhost:5000/api/students', { headers: { Authorization: `Bearer ${token}` } }),
        axios.get('http://localhost:5000/api/journals', { headers: { Authorization: `Bearer ${token}` } })
      ]);
      setAttendances(attRes.data);
      setStudents(stuRes.data);
      setJournals(jourRes.data);
    } catch (err) {
      if(err.response?.status === 401 || err.response?.status === 403) {
          navigate('/login');
      }
    }
  };

  const handleLogout = () => {
    localStorage.removeItem('token');
    localStorage.removeItem('user');
    navigate('/login');
  };

  const askChatbot = async (e) => {
    e.preventDefault();
    if (!chatInput.trim()) return;

    const newHistory = [...chatHistory, { sender: 'user', text: chatInput }];
    setChatHistory(newHistory);
    const question = chatInput;
    setChatInput('');

    try {
      const res = await axios.post('http://localhost:5000/api/chatbot', { message: question }, {
        headers: { Authorization: `Bearer ${localStorage.getItem('token')}` }
      });
      setChatHistory([...newHistory, { sender: 'bot', text: res.data.reply }]);
    } catch (err) {
      setChatHistory([...newHistory, { sender: 'bot', text: 'Maaf, terjadi kesalahan jaringan.' }]);
    }
  };

  return (
    <div style={{ minHeight: '100vh', display: 'flex', flexDirection: 'column' }}>
      
      {/* Header */}
      <header style={{ background: 'white', borderBottom: '1px solid var(--border)', padding: '1rem 2rem', position: 'sticky', top: 0, zIndex: 10 }}>
        <div style={{ maxWidth: '1400px', margin: '0 auto', display: 'flex', justifyContent: 'space-between', alignItems: 'center' }}>
          <div style={{ display: 'flex', alignItems: 'center', gap: '12px' }}>
            <div style={{ background: 'var(--primary)', padding: '8px', borderRadius: '8px', color: 'white' }}>
              <ShieldCheck size={24} />
            </div>
            <div>
              <h1 style={{ fontSize: '1.25rem', margin: 0 }}>Portal Guru PKL</h1>
              <p className="text-muted text-sm" style={{ margin: 0 }}>Monitoring Terpadu</p>
            </div>
          </div>
          
          <div style={{ display: 'flex', gap: '1rem' }}>
            <button onClick={() => setActiveTab('dashboard')} className={`btn ${activeTab === 'dashboard' ? '' : 'btn-danger'}`} style={{width: 'auto', padding: '0.5rem 1rem', background: activeTab === 'dashboard' ? 'var(--primary)' : 'white', color: activeTab === 'dashboard' ? 'white' : 'var(--text-main)', border: '1px solid var(--border)'}}>Dashboard</button>
            <button onClick={() => setActiveTab('students')} className={`btn ${activeTab === 'students' ? '' : 'btn-danger'}`} style={{width: 'auto', padding: '0.5rem 1rem', background: activeTab === 'students' ? 'var(--primary)' : 'white', color: activeTab === 'students' ? 'white' : 'var(--text-main)', border: '1px solid var(--border)'}}>Data Siswa</button>
            <button onClick={() => setActiveTab('journals')} className={`btn ${activeTab === 'journals' ? '' : 'btn-danger'}`} style={{width: 'auto', padding: '0.5rem 1rem', background: activeTab === 'journals' ? 'var(--primary)' : 'white', color: activeTab === 'journals' ? 'white' : 'var(--text-main)', border: '1px solid var(--border)'}}>Jurnal Kegiatan</button>
          </div>

          <div style={{ display: 'flex', alignItems: 'center', gap: '20px' }}>
            <div style={{ textAlign: 'right', display: { xs: 'none', sm: 'block' } }}>
              <p style={{ fontWeight: 600, fontSize: '0.9rem', margin: 0 }}>{user?.name || 'Guru Pembimbing'}</p>
            </div>
            <button onClick={handleLogout} className="btn btn-danger" style={{ width: 'auto', padding: '0.5rem 1rem', display: 'flex', gap: '8px' }}>
              <LogOut size={16} /> Keluar
            </button>
          </div>
        </div>
      </header>

      {/* Main Content */}
      <main style={{ flex: 1, padding: '2rem', maxWidth: '1400px', margin: '0 auto', width: '100%' }}>
        
        {activeTab === 'dashboard' && (
          <div className="animate-fade-in">
            <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(250px, 1fr))', gap: '1.5rem', marginBottom: '2rem' }}>
              <div className="card" style={{ display: 'flex', alignItems: 'center', gap: '1rem', padding: '1.5rem' }}>
                <div style={{ background: '#EEF2FF', color: '#4F46E5', padding: '1rem', borderRadius: '12px' }}><Users size={24} /></div>
                <div><p className="text-muted text-sm">Total Siswa Terdaftar</p><h2 style={{ fontSize: '1.5rem' }}>{students.length} Siswa</h2></div>
              </div>
              <div className="card" style={{ display: 'flex', alignItems: 'center', gap: '1rem', padding: '1.5rem' }}>
                <div style={{ background: '#D1FAE5', color: '#10B981', padding: '1rem', borderRadius: '12px' }}><Activity size={24} /></div>
                <div><p className="text-muted text-sm">Total Absen Hari Ini</p><h2 style={{ fontSize: '1.5rem' }}>{attendances.length} Log</h2></div>
              </div>
              <div className="card" style={{ display: 'flex', alignItems: 'center', gap: '1rem', padding: '1.5rem' }}>
                <div style={{ background: '#FEF3C7', color: '#D97706', padding: '1rem', borderRadius: '12px' }}><FileText size={24} /></div>
                <div><p className="text-muted text-sm">Total Jurnal</p><h2 style={{ fontSize: '1.5rem' }}>{journals.length} Jurnal</h2></div>
              </div>
            </div>

            <div style={{ display: 'grid', gridTemplateColumns: '2fr 1fr', gap: '2rem', alignItems: 'start' }}>
              {/* Table Section */}
              <div className="card">
                <h3 style={{ marginBottom: '1.5rem', display: 'flex', alignItems: 'center', gap: '8px' }}>
                  <Activity size={20} color="var(--primary)" /> Log Absensi Real-time
                </h3>
                
                <div className="table-wrapper">
                  <table>
                    <thead>
                      <tr>
                        <th>Nama Siswa</th>
                        <th>Lokasi Terkirim</th>
                        <th>Status</th>
                        <th>Waktu (WIB)</th>
                      </tr>
                    </thead>
                    <tbody>
                      {attendances.length === 0 ? (
                        <tr><td colSpan="4" className="text-center text-muted" style={{ padding: '2rem' }}>Belum ada data absen masuk.</td></tr>
                      ) : (
                        attendances.map(a => (
                          <tr key={a.id}>
                            <td style={{ fontWeight: 500 }}>{a.student_name}</td>
                            <td style={{ fontSize: '0.85rem' }}>{a.location_address || '-'}</td>
                            <td>
                              <span className={`badge ${a.status === 'hadir' ? 'badge-success' : 'badge-danger'}`}>
                                {a.status}
                              </span>
                            </td>
                            <td className="text-muted">{new Date(a.created_at).toLocaleString('id-ID')}</td>
                          </tr>
                        ))
                      )}
                    </tbody>
                  </table>
                </div>
              </div>

              {/* Chatbot Section */}
              <div className="card" style={{ padding: 0, overflow: 'hidden', display: 'flex', flexDirection: 'column', height: '500px' }}>
                <div style={{ background: 'var(--primary)', color: 'white', padding: '1rem 1.5rem', display: 'flex', alignItems: 'center', gap: '10px' }}>
                  <Bot size={24} />
                  <h3 style={{ margin: 0, color: 'white', fontSize: '1.1rem' }}>Asisten Virtual Guru</h3>
                </div>
                
                <div className="chat-messages" style={{ flex: 1, margin: 0, borderRadius: 0, background: '#F8FAFC' }}>
                  {chatHistory.map((chat, index) => (
                    <div key={index} className={`chat-bubble ${chat.sender === 'user' ? 'chat-user' : 'chat-bot'}`}>
                      {chat.text}
                    </div>
                  ))}
                </div>

                <form onSubmit={askChatbot} style={{ padding: '1rem', borderTop: '1px solid var(--border)', background: 'white', display: 'flex', gap: '10px' }}>
                  <input 
                    type="text" 
                    className="input" 
                    style={{ margin: 0 }}
                    placeholder="Ketik pertanyaan..." 
                    value={chatInput}
                    onChange={(e) => setChatInput(e.target.value)}
                  />
                  <button type="submit" className="btn" style={{ width: 'auto', padding: '0 1rem' }}>
                    <Send size={18} />
                  </button>
                </form>
              </div>
            </div>
          </div>
        )}

        {activeTab === 'students' && (
          <div className="card animate-fade-in">
            <h3 style={{ marginBottom: '1.5rem', display: 'flex', alignItems: 'center', gap: '8px' }}>
              <Users size={20} color="var(--primary)" /> Direktori Siswa Magang
            </h3>
            <div className="table-wrapper">
              <table>
                <thead>
                  <tr>
                    <th>Nama & Username</th>
                    <th>Jurusan</th>
                    <th>Tempat Magang</th>
                    <th>Alamat Perusahaan</th>
                  </tr>
                </thead>
                <tbody>
                  {students.map(s => (
                    <tr key={s.id}>
                      <td>
                        <div style={{ fontWeight: 600 }}>{s.name}</div>
                        <div className="text-muted text-sm">@{s.username}</div>
                      </td>
                      <td>{s.jurusan || <span className="text-muted italic">Belum diatur</span>}</td>
                      <td>{s.company_name || '-'}</td>
                      <td style={{ fontSize: '0.85rem' }}>{s.address || '-'}</td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          </div>
        )}

        {activeTab === 'journals' && (
          <div className="animate-fade-in">
            <h3 style={{ marginBottom: '1.5rem', display: 'flex', alignItems: 'center', gap: '8px' }}>
              <FileText size={20} color="var(--primary)" /> Laporan Jurnal Siswa
            </h3>
            <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fill, minmax(300px, 1fr))', gap: '1.5rem' }}>
              {journals.length === 0 ? (
                <p className="text-muted">Belum ada jurnal yang dikumpulkan.</p>
              ) : (
                journals.map(j => (
                  <div key={j.id} className="card" style={{ padding: '1.5rem', display: 'flex', flexDirection: 'column', gap: '1rem' }}>
                    <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'flex-start' }}>
                      <div>
                        <div style={{ fontWeight: 600 }}>{j.student_name}</div>
                        <div className="text-muted text-sm">{new Date(j.created_at).toLocaleDateString('id-ID')}</div>
                      </div>
                      <span className={`badge ${j.status === 'approved' ? 'badge-success' : 'badge-danger'}`}>{j.status}</span>
                    </div>
                    
                    {j.photo ? (
                      <div style={{ width: '100%', height: '150px', background: '#f1f5f9', borderRadius: '8px', backgroundImage: `url(http://localhost:5000/uploads/${j.photo})`, backgroundSize: 'cover', backgroundPosition: 'center' }} />
                    ) : (
                      <div style={{ width: '100%', height: '150px', background: '#f1f5f9', borderRadius: '8px', display: 'flex', alignItems: 'center', justifyContent: 'center', color: '#94a3b8' }}>
                        <Image size={40} />
                      </div>
                    )}
                    
                    <p style={{ fontSize: '0.9rem', lineHeight: 1.5 }}>"{j.activity}"</p>
                  </div>
                ))
              )}
            </div>
          </div>
        )}

      </main>
    </div>
  );
}
