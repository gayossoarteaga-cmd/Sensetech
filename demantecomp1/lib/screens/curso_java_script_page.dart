import 'package:flutter/material.dart';
import 'package:flutter_tts/flutter_tts.dart';

class CursoJavaScriptPage extends StatefulWidget {
  const CursoJavaScriptPage({super.key});

  @override
  State<CursoJavaScriptPage> createState() => _CursoJavaScriptPageState();
}

class _CursoJavaScriptPageState extends State<CursoJavaScriptPage> {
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

  @override
  Widget build(BuildContext context) {
    final Color bgColor = _isHighContrast ? Colors.black : Colors.white;
    final Color textColor = _isHighContrast ? Colors.white : Colors.black;
    final Color cardColor = Colors.white; // Las tarjetas siempre blancas
    final Color cardTextColor = Colors.black; // Texto dentro siempre negro

    return MediaQuery(
      data: MediaQuery.of(context).copyWith(textScaleFactor: _textScale),
      child: Scaffold(
        backgroundColor: bgColor,
        appBar: AppBar(
          backgroundColor: const Color(0xFF751D65),
          leading: Builder(
            builder: (context) => IconButton(
              icon: const Icon(Icons.menu),
              onPressed: () => Scaffold.of(context).openDrawer(),
            ),
          ),
          title: const Text('Curso de JavaScript'),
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
              'Contenido del Curso',
              style: TextStyle(
                fontSize: 20,
                fontWeight: FontWeight.bold,
                color: textColor,
              ),
            ),
            const SizedBox(height: 12),
            InkWell(
              onTap: () => _speak(
                  'Introducción al JavaScript. Video introductorio'),
              child: Card(
                color: cardColor,
                child: ListTile(
                  leading:
                      const Icon(Icons.play_circle_fill, color: Colors.green),
                  title: Text(
                    'Introducción al JavaScript',
                    style: TextStyle(color: cardTextColor),
                  ),
                  subtitle: Text(
                    'Video introductorio',
                    style: TextStyle(color: cardTextColor),
                  ),
                  trailing: IconButton(
                    icon: const Icon(Icons.play_arrow),
                    onPressed: () {
                      // Reproductor o enlace
                    },
                  ),
                ),
              ),
            ),
            InkWell(
              onTap: () => _speak(
                  'Videos de Actividades prácticas. Clase en video'),
              child: Card(
                color: cardColor,
                child: ListTile(
                  leading:
                      const Icon(Icons.play_circle_fill, color: Colors.green),
                  title: Text(
                    'Videos de Actividades prácticas',
                    style: TextStyle(color: cardTextColor),
                  ),
                  subtitle: Text(
                    'Clase en video',
                    style: TextStyle(color: cardTextColor),
                  ),
                ),
              ),
            ),
            InkWell(
              onTap: () =>
                  _speak('Actividades. Ejercicios prácticos para practicar'),
              child: Card(
                color: cardColor,
                child: ListTile(
                  leading: const Icon(Icons.assignment),
                  title: Text(
                    'Actividades',
                    style: TextStyle(color: cardTextColor),
                  ),
                  subtitle: Text(
                    'Ejercicios prácticos para practicar',
                    style: TextStyle(color: cardTextColor),
                  ),
                  trailing: ElevatedButton(
                    onPressed: () {
                      Navigator.pushNamed(context, '/actividad_js_1');
                    },
                    child: const Text('Resolver'),
                  ),
                ),
              ),
            ),
            const Divider(),
            Text(
              'Progreso del Curso',
              style: TextStyle(
                fontSize: 20,
                fontWeight: FontWeight.bold,
                color: textColor,
              ),
            ),
            const SizedBox(height: 8),
            LinearProgressIndicator(
              value: 0.3, // 30% completado
              backgroundColor: Colors.grey[300],
              color: Colors.green[800],
              minHeight: 10,
            ),
            const SizedBox(height: 20),
            Text(
              'Cuando completes todas las actividades y videos, se generará tu constancia.',
              style: TextStyle(
                fontSize: 14,
                fontStyle: FontStyle.italic,
                color: textColor,
              ),
            ),
          ],
        ),
      ),
    );
  }
}
