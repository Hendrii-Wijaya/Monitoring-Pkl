import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';
import 'dart:convert';
import 'login_screen.dart';
import 'profile_setup_screen.dart';

class AttendanceScreen extends StatefulWidget {
  const AttendanceScreen({super.key});

  @override
  State<AttendanceScreen> createState() => _AttendanceScreenState();
}

class _AttendanceScreenState extends State<AttendanceScreen> {
  bool _isLoading = false;
  String _companyName = '-';
  String _companyAddress = '-';
  List<dynamic> _attendances = [];

  @override
  void initState() {
    super.initState();
    _loadProfile();
    _fetchAttendances();
  }

  Future<void> _loadProfile() async {
    final prefs = await SharedPreferences.getInstance();
    final token = prefs.getString('token');

    try {
      final res = await http.get(
        Uri.parse('http://localhost:5000/api/profile'),
        headers: {'Authorization': 'Bearer $token'},
      );

      if (res.statusCode == 200) {
        final data = jsonDecode(res.body);
        if (data['isProfileComplete'] == true) {
          setState(() {
            _companyName = data['internship']['company_name'] ?? '-';
            _companyAddress = data['internship']['address'] ?? '-';
          });
          final prefs = await SharedPreferences.getInstance();
          await prefs.setBool('profileComplete', true);
          await prefs.setString('companyName', _companyName);
          await prefs.setString('companyAddress', _companyAddress);
        }
      }
    } catch (_) {}
  }

  Future<void> _fetchAttendances() async {
    final prefs = await SharedPreferences.getInstance();
    final token = prefs.getString('token');

    try {
      final res = await http.get(
        Uri.parse('http://localhost:5000/api/attendance'),
        headers: {'Authorization': 'Bearer $token'},
      );

      if (res.statusCode == 200) {
        setState(() {
          _attendances = jsonDecode(res.body);
        });
      }
    } catch (_) {}
  }

  Future<void> _checkIn() async {
    // Cek apakah profil sudah lengkap
    final prefs = await SharedPreferences.getInstance();
    final isComplete = prefs.getBool('profileComplete') ?? false;

    if (!isComplete) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(
            content: Text('⚠️ Silakan lengkapi data profil Anda terlebih dahulu!'),
            backgroundColor: Colors.orange,
            behavior: SnackBarBehavior.floating,
          ),
        );
        // Navigate ke profile setup
        final result = await Navigator.push(context, MaterialPageRoute(builder: (context) => const ProfileSetupScreen()));
        if (result == true) _loadProfile();
      }
      return;
    }

    setState(() => _isLoading = true);

    try {
      final token = prefs.getString('token');

      final response = await http.post(
        Uri.parse('http://localhost:5000/api/attendance/checkin'),
        headers: {
          'Content-Type': 'application/json',
          'Authorization': 'Bearer $token',
        },
        body: '{}',
      );

      if (response.statusCode == 201) {
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            const SnackBar(
              content: Text('✅ Absen Berhasil Terkirim!'),
              backgroundColor: Colors.green,
              behavior: SnackBarBehavior.floating,
            ),
          );
          _fetchAttendances();
        }
      } else {
        final data = jsonDecode(response.body);
        throw Exception(data['message'] ?? 'Gagal mengirim absen.');
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(e.toString()), backgroundColor: Colors.redAccent, behavior: SnackBarBehavior.floating),
        );
      }
    } finally {
      if (mounted) setState(() => _isLoading = false);
    }
  }

  void _logout() async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.clear();
    if (mounted) {
      Navigator.pushReplacement(context, MaterialPageRoute(builder: (context) => const LoginScreen()));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.grey[100],
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(20),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            // Info Lokasi Magang
            Container(
              decoration: BoxDecoration(
                color: Colors.white,
                borderRadius: BorderRadius.circular(16),
                boxShadow: [BoxShadow(color: Colors.black.withOpacity(0.05), blurRadius: 10, offset: const Offset(0, 4))],
              ),
              padding: const EdgeInsets.all(20),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const Row(
                    children: [
                      Icon(Icons.business_rounded, color: Color(0xFF4F46E5)),
                      SizedBox(width: 8),
                      Text('Lokasi Magang Saya', style: TextStyle(fontWeight: FontWeight.bold, fontSize: 16)),
                    ],
                  ),
                  const SizedBox(height: 12),
                  Text(_companyName, style: const TextStyle(fontSize: 18, fontWeight: FontWeight.w600)),
                  const SizedBox(height: 4),
                  Row(
                    children: [
                      Icon(Icons.pin_drop_outlined, size: 16, color: Colors.grey[600]),
                      const SizedBox(width: 4),
                      Expanded(child: Text(_companyAddress, style: TextStyle(color: Colors.grey[600], fontSize: 13))),
                    ],
                  ),
                  const SizedBox(height: 12),
                  InkWell(
                    onTap: () async {
                      final result = await Navigator.push(context, MaterialPageRoute(builder: (context) => const ProfileSetupScreen()));
                      if (result == true) _loadProfile();
                    },
                    child: const Text('Ubah Data Profil →', style: TextStyle(color: Color(0xFF4F46E5), fontWeight: FontWeight.w600, fontSize: 13)),
                  ),
                ],
              ),
            ),
            const SizedBox(height: 24),

            // Tombol Absen
            GestureDetector(
              onTap: _isLoading ? null : _checkIn,
              child: Container(
                height: 160,
                decoration: BoxDecoration(
                  borderRadius: BorderRadius.circular(20),
                  gradient: const LinearGradient(
                    colors: [Color(0xFF4F46E5), Color(0xFF7C3AED)],
                    begin: Alignment.topLeft,
                    end: Alignment.bottomRight,
                  ),
                  boxShadow: [
                    BoxShadow(color: const Color(0xFF4F46E5).withOpacity(0.4), blurRadius: 20, offset: const Offset(0, 8)),
                  ],
                ),
                child: Center(
                  child: _isLoading
                      ? const CircularProgressIndicator(color: Colors.white, strokeWidth: 3)
                      : const Column(
                          mainAxisAlignment: MainAxisAlignment.center,
                          children: [
                            Icon(Icons.fingerprint_rounded, size: 56, color: Colors.white),
                            SizedBox(height: 8),
                            Text('KIRIM ABSEN', style: TextStyle(color: Colors.white, fontSize: 22, fontWeight: FontWeight.bold, letterSpacing: 2)),
                            SizedBox(height: 4),
                            Text('Ketuk untuk absen masuk hari ini', style: TextStyle(color: Colors.white70, fontSize: 12)),
                          ],
                        ),
                ),
              ),
            ),
            const SizedBox(height: 24),

            // Riwayat Absen
            const Text('Riwayat Absensi', style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
            const SizedBox(height: 12),
            if (_attendances.isEmpty)
              Container(
                padding: const EdgeInsets.all(32),
                decoration: BoxDecoration(color: Colors.white, borderRadius: BorderRadius.circular(16)),
                child: const Center(child: Text('Belum ada riwayat absen.', style: TextStyle(color: Colors.grey))),
              )
            else
              ..._attendances.map((a) => Container(
                margin: const EdgeInsets.only(bottom: 10),
                padding: const EdgeInsets.all(16),
                decoration: BoxDecoration(
                  color: Colors.white,
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Row(
                  children: [
                    Container(
                      padding: const EdgeInsets.all(10),
                      decoration: BoxDecoration(
                        color: a['status'] == 'hadir' ? const Color(0xFFD1FAE5) : const Color(0xFFFEE2E2),
                        borderRadius: BorderRadius.circular(10),
                      ),
                      child: Icon(
                        a['status'] == 'hadir' ? Icons.check_circle : Icons.warning_rounded,
                        color: a['status'] == 'hadir' ? const Color(0xFF10B981) : Colors.redAccent,
                      ),
                    ),
                    const SizedBox(width: 14),
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            a['type'] == 'check_in' ? 'Absen Masuk' : 'Absen Keluar',
                            style: const TextStyle(fontWeight: FontWeight.w600),
                          ),
                          Text(
                            a['location_address'] ?? '-',
                            style: const TextStyle(fontSize: 12, color: Colors.grey),
                          ),
                        ],
                      ),
                    ),
                    Text(
                      DateTime.parse(a['created_at']).toLocal().toString().substring(11, 16),
                      style: const TextStyle(fontWeight: FontWeight.bold, color: Color(0xFF4F46E5)),
                    ),
                  ],
                ),
              )),
          ],
        ),
      ),
    );
  }
}
