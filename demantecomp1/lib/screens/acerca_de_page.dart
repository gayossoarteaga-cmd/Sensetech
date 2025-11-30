import 'package:flutter/material.dart';
import 'package:flutter_tts/flutter_tts.dart';

class AcercaDePage extends StatefulWidget {
  const AcercaDePage({super.key});

  @override
  State<AcercaDePage> createState() => _AcercaDePageState();
}

class _AcercaDePageState extends State<AcercaDePage> {
  final FlutterTts flutterTts = FlutterTts();

  bool _isHighContrast = false;
  bool _isTtsEnabled = false;
  double _textScale = 1.0;

  Future<void> _speak(String text) async {
    await flutterTts.setLanguage('es-MX');
    await flutterTts.setPitch(1.0);
    await flutterTts.speak(text);
  }

  @override
  Widget build(BuildContext context) {
    final bgColor = _isHighContrast ? Colors.black : Colors.white;
    final textColor = Colors.black;

    final acercaDeText = '''
Nuestra Misión: Brindar educación accesible y de calidad mediante una plataforma móvil centrada en el aprendizaje por competencias.

Nuestra Visión: Convertirnos en una de las plataformas líderes en formación básica en programación y desarrollo personal en línea.

Nuestros Objetivos:
- Ofrecer cursos básicos accesibles para todos.
- Acompañar el proceso de aprendizaje con recursos útiles.
- Medir el progreso del usuario y otorgar certificaciones.
- Crear una comunidad de aprendizaje comprometida.
''';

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
            'Acerca de Nosotros',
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
        body: Padding(
          padding: const EdgeInsets.all(20.0),
          child: InkWell(
            onTap: () {
              if (_isTtsEnabled) {
                _speak(acercaDeText);
              }
            },
            child: Card(
              color: Colors.white, // Fondo siempre blanco para legibilidad
              elevation: 4,
              child: Padding(
                padding: const EdgeInsets.all(20.0),
                child: ListView(
                  children: [
                    Text(
                      'Nuestra Misión',
                      style: TextStyle(
                          fontSize: 20,
                          fontWeight: FontWeight.bold,
                          color: textColor),
                    ),
                    const SizedBox(height: 8),
                    Text(
                      'Brindar educación accesible y de calidad mediante una plataforma móvil centrada en el aprendizaje por competencias.',
                      style: TextStyle(color: textColor),
                    ),
                    const SizedBox(height: 20),
                    Text(
                      'Nuestra Visión',
                      style: TextStyle(
                          fontSize: 20,
                          fontWeight: FontWeight.bold,
                          color: textColor),
                    ),
                    const SizedBox(height: 8),
                    Text(
                      'Convertirnos en una de las plataformas líderes en formación básica en programación y desarrollo personal en línea.',
                      style: TextStyle(color: textColor),
                    ),
                    const SizedBox(height: 20),
                    Text(
                      'Nuestros Objetivos',
                      style: TextStyle(
                          fontSize: 20,
                          fontWeight: FontWeight.bold,
                          color: textColor),
                    ),
                    const SizedBox(height: 8),
                    Text(
                      '- Ofrecer cursos básicos accesibles para todos.\n'
                      '- Acompañar el proceso de aprendizaje con recursos útiles.\n'
                      '- Medir el progreso del usuario y otorgar certificaciones.\n'
                      '- Crear una comunidad de aprendizaje comprometida.',
                      style: TextStyle(color: textColor),
                    ),
                  ],
                ),
              ),
            ),
          ),
        ),
      ),
    );
  }
}
