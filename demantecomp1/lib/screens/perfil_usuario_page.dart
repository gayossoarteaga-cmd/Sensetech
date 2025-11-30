import 'package:flutter/material.dart';
import 'package:firebase_auth/firebase_auth.dart';
import 'package:cloud_firestore/cloud_firestore.dart';
import 'package:flutter_tts/flutter_tts.dart';

class PerfilUsuarioPage extends StatefulWidget {
  const PerfilUsuarioPage({super.key});

  @override
  State<PerfilUsuarioPage> createState() => _PerfilUsuarioPageState();
}

class _PerfilUsuarioPageState extends State<PerfilUsuarioPage> {
  final FlutterTts flutterTts = FlutterTts();

  bool _isHighContrast = false;
  bool _isTtsEnabled = false;
  double _textScale = 1.0;

  Future<void> _speak(String text) async {
    await flutterTts.setLanguage('es-MX');
    await flutterTts.setPitch(1.0);
    await flutterTts.speak(text);
  }

  Future<String?> obtenerNombreUsuario(String uid) async {
    try {
      final doc = await FirebaseFirestore.instance.collection('usuarios').doc(uid).get();
      if (doc.exists) {
        return doc.data()?['nombre'];
      }
    } catch (e) {
      print('Error al obtener el nombre del usuario: $e');
    }
    return null;
  }

  @override
  Widget build(BuildContext context) {
    final user = FirebaseAuth.instance.currentUser;
    final bgColor = _isHighContrast ? Colors.black : Colors.white;
    final textColor = Colors.black;

    return MediaQuery(
      data: MediaQuery.of(context).copyWith(textScaleFactor: _textScale),
      child: Scaffold(
        backgroundColor: bgColor,
        appBar: AppBar(
          backgroundColor: const Color(0xFF751D65),
          leading: Builder(
            builder: (context) => IconButton(
              icon: const Icon(Icons.menu),
              onPressed: () {
                Scaffold.of(context).openDrawer();
              },
            ),
          ),
          title: const Text(
            'Mi Perfil',
            style: TextStyle(color: Colors.white),
          ),
          actions: [
            IconButton(
              icon: const Icon(Icons.arrow_back),
              onPressed: () {
                Navigator.pop(context);
              },
            ),
          ],
        ),
        drawer: Drawer(
          child: ListView(
            padding: EdgeInsets.zero,
            children: [
              const DrawerHeader(
                decoration: BoxDecoration(
                  color: Color(0xFF751D65),
                ),
                child: Text(
                  'Accesibilidad Digital',
                  style: TextStyle(color: Colors.white, fontSize: 20),
                ),
              ),
              SwitchListTile(
                title: const Text('Alto Contraste'),
                value: _isHighContrast,
                onChanged: (bool value) {
                  setState(() {
                    _isHighContrast = value;
                  });
                  if (_isTtsEnabled) {
                    _speak(value
                        ? 'Alto contraste activado'
                        : 'Alto contraste desactivado');
                  }
                },
              ),
              SwitchListTile(
                title: const Text('Lectura en Voz Alta'),
                value: _isTtsEnabled,
                onChanged: (bool value) {
                  setState(() {
                    _isTtsEnabled = value;
                  });
                  if (_isTtsEnabled) {
                    _speak('Lectura en voz alta activada');
                  } else {
                    _speak('Lectura en voz alta desactivada');
                  }
                },
              ),
              ListTile(
                leading: const Icon(Icons.zoom_in),
                title: const Text('Aumentar Texto'),
                onTap: () {
                  setState(() {
                    if (_textScale < 2.0) _textScale += 0.1;
                  });
                  if (_isTtsEnabled) {
                    _speak('Aumento de texto activado');
                  }
                },
              ),
              ListTile(
                leading: const Icon(Icons.zoom_out),
                title: const Text('Reducir Texto'),
                onTap: () {
                  setState(() {
                    if (_textScale > 0.8) _textScale -= 0.1;
                  });
                  if (_isTtsEnabled) {
                    _speak('Reducción de texto activada');
                  }
                },
              ),
            ],
          ),
        ),
        body: user == null
            ? const Center(child: Text('No hay sesión activa.'))
            : FutureBuilder<String?>(
                future: obtenerNombreUsuario(user.uid),
                builder: (context, snapshot) {
                  if (snapshot.connectionState == ConnectionState.waiting) {
                    return const Center(child: CircularProgressIndicator());
                  }
                  if (snapshot.hasError) {
                    return const Center(child: Text('Error al cargar los datos.'));
                  }

                  final nombre = snapshot.data ?? 'No disponible';
                  final correo = user.email ?? 'No disponible';

                  return Padding(
                    padding: const EdgeInsets.all(20.0),
                    child: InkWell(
                      onTap: () {
                        if (_isTtsEnabled) {
                          _speak('Nombre: $nombre, Correo: $correo');
                        }
                      },
                      child: Card(
                        color: Colors.white, // Siempre blanca
                        elevation: 4,
                        child: Padding(
                          padding: const EdgeInsets.all(20.0),
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(
                                'Información del Usuario:',
                                style: TextStyle(
                                  fontSize: 18,
                                  fontWeight: FontWeight.bold,
                                  color: textColor,
                                ),
                              ),
                              const SizedBox(height: 12),
                              Text('Nombre: $nombre',
                                  style: TextStyle(color: textColor)),
                              Text('Correo: $correo',
                                  style: TextStyle(color: textColor)),
                              const SizedBox(height: 20),
                              ElevatedButton(
                                onPressed: () {
                                  FirebaseAuth.instance.signOut();
                                  Navigator.pushReplacementNamed(context, '/login');
                                },
                                style: ElevatedButton.styleFrom(
                                    backgroundColor: Colors.red),
                                child: const Text('Cerrar Sesión'),
                              ),
                            ],
                          ),
                        ),
                      ),
                    ),
                  );
                },
              ),
      ),
    );
  }
}
