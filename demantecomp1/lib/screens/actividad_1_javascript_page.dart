import 'package:flutter/material.dart';
import 'package:url_launcher/url_launcher.dart';
import 'package:flutter_tts/flutter_tts.dart';

class Actividad1JavaScriptPage extends StatefulWidget {
  const Actividad1JavaScriptPage({super.key});

  @override
  State<Actividad1JavaScriptPage> createState() => _Actividad1JavaScriptPageState();
}

class _Actividad1JavaScriptPageState extends State<Actividad1JavaScriptPage> {
  final FlutterTts flutterTts = FlutterTts();
  bool _isHighContrast = false;
  bool _isTtsEnabled = false;
  double _textScale = 1.0;

  Future<void> _speak(String text) async {
    if (!_isTtsEnabled) return;
    await flutterTts.setLanguage('es-MX');
    await flutterTts.setPitch(1.0);
    await flutterTts.speak(text);
  }

  Future<void> _abrirUrl(String url) async {
    final Uri uri = Uri.parse(url);
    if (await canLaunchUrl(uri)) {
      await launchUrl(uri, mode: LaunchMode.externalApplication);
      _speak('Abriendo enlace');
    } else {
      throw 'No se pudo abrir el enlace: $url';
    }
  }

  @override
  Widget build(BuildContext context) {
    final Color bgColor = _isHighContrast ? Colors.black : Colors.white;
    final Color textColor = _isHighContrast ? Colors.white : Colors.black;
    final Color cardColor = Colors.white;
    final Color cardTextColor = Colors.black;

    return MediaQuery(
      data: MediaQuery.of(context).copyWith(textScaleFactor: _textScale),
      child: Scaffold(
        backgroundColor: bgColor,
        appBar: AppBar(
          title: const Text('Actividades - JavaScript'),
          backgroundColor: const Color(0xFF751D65),
          leading: Builder(
            builder: (context) => IconButton(
              icon: const Icon(Icons.menu),
              onPressed: () => Scaffold.of(context).openDrawer(),
            ),
          ),
        ),
        drawer: Drawer(
          child: ListView(
            padding: EdgeInsets.zero,
            children: [
              const DrawerHeader(
                decoration: BoxDecoration(color: Color(0xFF751D65)),
                child: Text(
                  'Accesibilidad Digital',
                  style: TextStyle(color: Colors.white, fontSize: 20),
                ),
              ),
              SwitchListTile(
                title: const Text('Alto Contraste'),
                value: _isHighContrast,
                onChanged: (value) {
                  setState(() {
                    _isHighContrast = value;
                  });
                  _speak(value
                      ? 'Alto contraste activado'
                      : 'Alto contraste desactivado');
                },
              ),
              SwitchListTile(
                title: const Text('Lectura en Voz Alta'),
                value: _isTtsEnabled,
                onChanged: (value) {
                  setState(() {
                    _isTtsEnabled = value;
                  });
                  _speak(value
                      ? 'Lectura en voz alta activada'
                      : 'Lectura en voz alta desactivada');
                },
              ),
              ListTile(
                leading: const Icon(Icons.zoom_in),
                title: const Text('Aumentar Texto'),
                onTap: () {
                  setState(() {
                    if (_textScale < 2.0) _textScale += 0.1;
                  });
                  _speak('Aumento de texto activado');
                },
              ),
              ListTile(
                leading: const Icon(Icons.zoom_out),
                title: const Text('Reducir Texto'),
                onTap: () {
                  setState(() {
                    if (_textScale > 0.8) _textScale -= 0.1;
                  });
                  _speak('Reducción de texto activada');
                },
              ),
            ],
          ),
        ),
        body: ListView(
          padding: const EdgeInsets.all(20.0),
          children: [
            Text(
              'Introducción Teórica',
              style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold, color: textColor),
            ),
            const SizedBox(height: 12),
            Card(
              color: cardColor,
              child: ListTile(
                leading: const Icon(Icons.slideshow),
                title: Text('Ver presentación Prezi', style: TextStyle(color: cardTextColor)),
                onTap: () {
                  _abrirUrl('https://prezi.com/view/5iNsFAywFR3fq6QbjmjQ/');
                  _speak('Ver presentación Prezi');
                },
              ),
            ),
            Card(
              color: cardColor,
              child: ListTile(
                leading: const Icon(Icons.quiz),
                title: Text('Cuestionario diagnóstico', style: TextStyle(color: cardTextColor)),
                onTap: () {
                  _abrirUrl('https://forms.gle/WWGkf88GJUq9yZSk8');
                  _speak('Cuestionario diagnóstico');
                },
              ),
            ),
            Card(
              color: cardColor,
              child: ListTile(
                leading: const Icon(Icons.video_library),
                title: Text('Ver video introductorio', style: TextStyle(color: cardTextColor)),
                onTap: () {
                  _abrirUrl('https://youtu.be/qns3wUBs9RM');
                  _speak('Ver video introductorio');
                },
              ),
            ),
            const SizedBox(height: 24),
            Text(
              'Material y Actividades',
              style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold, color: textColor),
            ),
            const SizedBox(height: 12),
            Card(
              color: cardColor,
              child: ListTile(
                leading: const Icon(Icons.play_circle_fill),
                title: Text('Actividad Parte 1 (video)', style: TextStyle(color: cardTextColor)),
                onTap: () {
                  _abrirUrl('https://youtu.be/kdBIcTQ7y9I');
                  _speak('Actividad Parte 1 video');
                },
              ),
            ),
            Card(
              color: cardColor,
              child: ListTile(
                leading: const Icon(Icons.play_circle_fill),
                title: Text('Actividad Parte 2 (video)', style: TextStyle(color: cardTextColor)),
                onTap: () {
                  _abrirUrl('https://youtu.be/BtAimwMWjmE');
                  _speak('Actividad Parte 2 video');
                },
              ),
            ),
            Card(
              color: cardColor,
              child: ListTile(
                leading: const Icon(Icons.task_alt),
                title: Text('Resolver ahora', style: TextStyle(color: cardTextColor)),
                onTap: () {
                  _speak('Resolver ahora');
                  // Aquí podrías implementar la actividad
                },
              ),
            ),
            const SizedBox(height: 24),
            Text(
              'Entrega de Actividades',
              style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold, color: textColor),
            ),
            const SizedBox(height: 10),
            Card(
              color: cardColor,
              child: ListTile(
                leading: const Icon(Icons.upload_file),
                title: Text('Subir actividad', style: TextStyle(color: cardTextColor)),
                onTap: () {
                  _abrirUrl('https://drive.google.com/drive/folders/1MDO-wlnifb_n9klg5vcuoYFw27Spyke2');
                  _speak('Subir actividad');
                },
              ),
            ),
            const SizedBox(height: 24),
            Text(
              'Evaluación Final',
              style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold, color: textColor),
            ),
            const SizedBox(height: 10),
            Card(
              color: cardColor,
              child: ListTile(
                leading: const Icon(Icons.assignment_turned_in),
                title: Text('Ir a evaluación final', style: TextStyle(color: cardTextColor)),
                onTap: () {
                  _abrirUrl('https://forms.gle/yiLBBgx5491PbnHL9');
                  _speak('Ir a evaluación final');
                },
              ),
            ),
            const SizedBox(height: 24),
            Text(
              'Progreso del Curso',
              style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold, color: textColor),
            ),
            const SizedBox(height: 8),
            LinearProgressIndicator(
              value: 0.3,
              backgroundColor: Colors.grey[300],
              color: Colors.green[800],
              minHeight: 10,
            ),
            const SizedBox(height: 10),
            Text(
              'Completa todas las actividades para recibir tu certificado.',
              style: TextStyle(fontStyle: FontStyle.italic, color: textColor),
            ),
          ],
        ),
      ),
    );
  }
}
