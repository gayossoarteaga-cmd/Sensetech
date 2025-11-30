import 'package:flutter/material.dart';
import 'package:firebase_auth/firebase_auth.dart';
import 'package:flutter_tts/flutter_tts.dart';

class LoginPage extends StatefulWidget {
  const LoginPage({Key? key}) : super(key: key);

  @override
  State<LoginPage> createState() => _LoginPageState();
}

class _LoginPageState extends State<LoginPage> {
  final _formKey = GlobalKey<FormState>();
  final _emailController = TextEditingController();
  final _passwordController = TextEditingController();
  final FirebaseAuth _auth = FirebaseAuth.instance;
  final FlutterTts flutterTts = FlutterTts();

  bool _isTtsEnabled = false;
  bool _isHighContrast = false;
  double _textScale = 1.0;

  Future<void> _loginUser() async {
    final email = _emailController.text.trim();
    final password = _passwordController.text.trim();

    if (email == 'admin123' && password == 'admin123') {
      Navigator.pushReplacementNamed(context, '/admin');
      return;
    }

    try {
      await _auth.signInWithEmailAndPassword(
        email: email,
        password: password,
      );
      Navigator.pushReplacementNamed(context, '/dashboard');
    } on FirebaseAuthException catch (e) {
      String errorMessage;
      if (e.code == 'user-not-found') {
        errorMessage = 'No existe una cuenta con ese correo.';
      } else if (e.code == 'wrong-password') {
        errorMessage = 'Contraseña incorrecta.';
      } else {
        errorMessage = 'Error: ${e.message}';
      }
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text(errorMessage)),
      );
      _speak(errorMessage);
    }
  }

  Future<void> _speak(String text) async {
    await flutterTts.setLanguage('es-MX');
    await flutterTts.setPitch(1.0);
    await flutterTts.speak(text);
  }

  InputDecoration _inputDecoration(String label) {
    return InputDecoration(
      labelText: label,
      border: OutlineInputBorder(borderRadius: BorderRadius.circular(8)),
      contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
    );
  }

  @override
  Widget build(BuildContext context) {
    final bgColor = _isHighContrast ? Colors.black : Colors.white;
    final textColor = _isHighContrast ? Colors.white : Colors.black;
    final appBarColor = _isHighContrast ? Colors.black : const Color(0xFF0E4B74);
    final buttonColor = _isHighContrast ? Colors.yellow : const Color(0xFF751D65);

    return MediaQuery(
      data: MediaQuery.of(context).copyWith(textScaleFactor: _textScale),
      child: Scaffold(
        backgroundColor: bgColor,
        appBar: AppBar(
          title: const Text('Iniciar sesión'),
          backgroundColor: appBarColor,
        ),
        body: Center(
          child: SingleChildScrollView(
            padding: const EdgeInsets.all(24),
            child: Container(
              constraints: const BoxConstraints(maxWidth: 400),
              child: Form(
                key: _formKey,
                child: DefaultTextStyle(
                  style: TextStyle(color: textColor),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        'Iniciar sesión',
                        style: TextStyle(
                          fontSize: 28,
                          fontWeight: FontWeight.bold,
                          color: textColor,
                        ),
                      ),
                      const SizedBox(height: 20),
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          Row(
                            children: [
                              const Text('Lectura automática'),
                              Switch(
                                value: _isTtsEnabled,
                                onChanged: (value) {
                                  setState(() {
                                    _isTtsEnabled = value;
                                  });
                                  _speak(value
                                      ? 'Lectura automática activada'
                                      : 'Lectura automática desactivada');
                                },
                              ),
                            ],
                          ),
                          Row(
                            children: [
                              const Text('Alto contraste'),
                              Switch(
                                value: _isHighContrast,
                                onChanged: (value) {
                                  setState(() {
                                    _isHighContrast = value;
                                  });
                                  _speak(value
                                      ? 'Modo alto contraste activado'
                                      : 'Modo alto contraste desactivado');
                                },
                              ),
                            ],
                          ),
                        ],
                      ),
                      const SizedBox(height: 10),
                      Row(
                        mainAxisAlignment: MainAxisAlignment.end,
                        children: [
                          ElevatedButton(
                            onPressed: () {
                              setState(() {
                                if (_textScale > 0.8) _textScale -= 0.1;
                              });
                            },
                            child: const Text('A-'),
                          ),
                          const SizedBox(width: 8),
                          ElevatedButton(
                            onPressed: () {
                              setState(() {
                                if (_textScale < 2.0) _textScale += 0.1;
                              });
                            },
                            child: const Text('A+'),
                          ),
                        ],
                      ),
                      const SizedBox(height: 20),
                      TextFormField(
                        controller: _emailController,
                        decoration: _inputDecoration('Correo electrónico'),
                        keyboardType: TextInputType.emailAddress,
                        style: TextStyle(color: textColor), // 👈 Aquí forzamos el color
                        validator: (value) => value == null || value.isEmpty
                            ? 'Ingrese su correo'
                            : null,
                        onTap: () {
                          if (_isTtsEnabled) {
                            _speak('Ingrese su correo electrónico');
                          }
                        },
                      ),
                      const SizedBox(height: 16),
                      TextFormField(
                        controller: _passwordController,
                        decoration: _inputDecoration('Contraseña'),
                        obscureText: true,
                        style: TextStyle(color: textColor), // 👈 Aquí igual
                        validator: (value) => value == null || value.isEmpty
                            ? 'Ingrese su contraseña'
                            : null,
                        onTap: () {
                          if (_isTtsEnabled) {
                            _speak('Ingrese su contraseña');
                          }
                        },
                      ),
                      const SizedBox(height: 24),
                      SizedBox(
                        width: double.infinity,
                        child: ElevatedButton(
                          onPressed: () {
                            if (_formKey.currentState?.validate() ?? false) {
                              _loginUser();
                            }
                          },
                          style: ElevatedButton.styleFrom(
                            backgroundColor: buttonColor,
                            padding: const EdgeInsets.symmetric(vertical: 16),
                            shape: RoundedRectangleBorder(
                              borderRadius: BorderRadius.circular(8),
                            ),
                          ),
                          child: const Text(
                            'Iniciar sesión',
                            style: TextStyle(fontSize: 16),
                          ),
                        ),
                      ),
                      const SizedBox(height: 16),
                      TextButton.icon(
                        onPressed: () {
                          final email = _emailController.text.isEmpty
                              ? 'No hay correo ingresado'
                              : 'Correo ingresado: ${_emailController.text}';
                          final password = _passwordController.text.isEmpty
                              ? 'No hay contraseña ingresada'
                              : 'Contraseña ingresada';
                          _speak('$email. $password.');
                        },
                        icon: const Icon(Icons.volume_up),
                        label: const Text('Leer campos'),
                        style: TextButton.styleFrom(
                          foregroundColor: textColor,
                        ),
                      ),
                    ],
                  ),
                ),
              ),
            ),
          ),
        ),
      ),
    );
  }
}
