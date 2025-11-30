import 'package:cloud_firestore/cloud_firestore.dart';
import 'package:firebase_auth/firebase_auth.dart';
import 'package:flutter/material.dart';
import 'package:flutter_tts/flutter_tts.dart';

class MisCursosPage extends StatefulWidget {
  const MisCursosPage({super.key});

  @override
  State<MisCursosPage> createState() => _MisCursosPageState();
}

class _MisCursosPageState extends State<MisCursosPage> {
  bool _isHighContrast = false;
  bool _isTtsEnabled = false;
  double _textScale = 1.0;

  final FlutterTts flutterTts = FlutterTts();

  Future<void> _speak(String text) async {
    await flutterTts.setLanguage('es-MX');
    await flutterTts.setPitch(1.0);
    await flutterTts.speak(text);
  }

  @override
  Widget build(BuildContext context) {
    final user = FirebaseAuth.instance.currentUser;

    final bgColor = _isHighContrast ? Colors.black : Colors.white;
    final textColor = Colors.black;

    if (user == null) {
      return const Center(child: Text('Usuario no autenticado.'));
    }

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
            'Mis Cursos',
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
        body: StreamBuilder<QuerySnapshot>(
          stream: FirebaseFirestore.instance
              .collection('inscripciones')
              .where('uid', isEqualTo: user.uid)
              .snapshots(),
          builder: (context, snapshot) {
            if (snapshot.connectionState == ConnectionState.waiting) {
              return const Center(child: CircularProgressIndicator());
            }

            final cursos = snapshot.data?.docs ?? [];

            if (cursos.isEmpty) {
              return const Center(
                  child: Text('No estás inscrito en ningún curso.'));
            }

            return ListView.builder(
              padding: const EdgeInsets.all(16.0),
              itemCount: cursos.length,
              itemBuilder: (context, index) {
                final data = cursos[index].data() as Map<String, dynamic>;

                return Card(
                  margin: const EdgeInsets.only(bottom: 12),
                  child: ListTile(
                    leading: const Icon(Icons.book, color: Colors.green),
                    title: Text(
                      data['nombreCurso'] ?? 'Curso',
                      style: TextStyle(color: textColor),
                    ),
                    subtitle: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text('Progreso: ${data['progreso']}%',
                            style: TextStyle(color: textColor)),
                        Text(
                          'Calificación: ${data['calificacion'] ?? 'Sin calificar'}',
                          style: TextStyle(color: textColor),
                        ),
                        Text(
                          'Retroalimentación: ${data['retroalimentacion'] ?? 'Ninguna'}',
                          style: TextStyle(color: textColor),
                        ),
                        if (data['certificadoOtorgado'] == true)
                          Text(
                            'Certificado otorgado el ${data['fechaCertificado'] ?? ''}',
                            style: TextStyle(color: textColor),
                          ),
                      ],
                    ),
                    onTap: () {
                      if (_isTtsEnabled) {
                        final texto = 'Curso ${data['nombreCurso'] ?? ''}. '
                            'Progreso ${data['progreso']} por ciento. '
                            'Calificación ${data['calificacion'] ?? 'sin calificar'}. '
                            'Retroalimentación ${data['retroalimentacion'] ?? 'ninguna'}.';
                        _speak(texto);
                      }
                    },
                  ),
                );
              },
            );
          },
        ),
      ),
    );
  }
}
