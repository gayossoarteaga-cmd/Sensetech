import 'package:flutter/material.dart';
import 'package:firebase_auth/firebase_auth.dart';
import 'package:cloud_firestore/cloud_firestore.dart';
import 'package:flutter_tts/flutter_tts.dart';

class RegisterPage extends StatefulWidget {
  const RegisterPage({Key? key}) : super(key: key);

  @override
  State<RegisterPage> createState() => _RegisterPageState();
}

class _RegisterPageState extends State<RegisterPage> {
  final _formKey = GlobalKey<FormState>();
  final _nameController = TextEditingController();
  final _emailController = TextEditingController();
  final _passwordController = TextEditingController();
  final FirebaseAuth _auth = FirebaseAuth.instance;
  final FlutterTts flutterTts = FlutterTts();

  bool _isTtsEnabled = false;
  bool _isHighContrast = false;
  double _textScale = 1.0;

  Future<void> _registerUser() async {
    final email = _emailController.text.trim();
    final password = _passwordController.text.trim();
    final nombre = _nameController.text.trim();

    try {
      final userCredential = await _auth.createUserWithEmailAndPassword(
        email: email,
        password: password,
      );

      final uid = userCredential.user!.uid;
      await FirebaseFirestore.instance.collection('usuarios').doc(uid).set({
        'nombre': nombre,
        'correo': email,
        'rol': 'usuario',
      });

      Navigator.pushReplacementNamed(context, '/dashboard');
    } on FirebaseAuthException catch (e) {
      String errorMessage = 'Ocurrió un error';
      if (e.code == 'email-already-in-use') {
        errorMessage = 'El correo ya está en uso.';
      } else if (e.code == 'invalid-email') {
        errorMessage = 'Correo inválido.';
      } else if (e.code == 'weak-password') {
        errorMessage = 'La contraseña es muy débil.';
      } else {
        errorMessage = 'Error inesperado: ${e.message}';
      }

      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text(errorMessage)),
      );
      _speak(errorMessage);
    } catch (_) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Ocurrió un error inesperado')),
      );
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
          title: const Text('Registro de Usuario'),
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
                        'Registrarse',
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
                        controller: _nameController,
                        decoration: _inputDecoration('Nombre completo'),
                        style: TextStyle(color: textColor), // 👈 Aquí se fuerza el color
                        validator: (value) =>
                            value == null || value.isEmpty ? 'Ingrese su nombre' : null,
                        onTap: () {
                          if (_isTtsEnabled) {
                            _speak('Ingrese su nombre completo');
                          }
                        },
                      ),
                      const SizedBox(height: 16),
                      TextFormField(
                        controller: _emailController,
                        decoration: _inputDecoration('Correo electrónico'),
                        keyboardType: TextInputType.emailAddress,
                        style: TextStyle(color: textColor), // 👈 Aquí igual
                        validator: (value) {
                          if (value == null || value.isEmpty) return 'Ingrese su correo';
                          if (!RegExp(r'^[^@]+@[^@]+\.[^@]+').hasMatch(value)) {
                            return 'Correo no válido';
                          }
                          return null;
                        },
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
                        style: TextStyle(color: textColor), // 👈 Y aquí también
                        validator: (value) => value == null || value.length < 6
                            ? 'Mínimo 6 caracteres'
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
                            if (_formKey.currentState!.validate()) {
                              _registerUser();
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
                            'Registrarse',
                            style: TextStyle(fontSize: 16),
                          ),
                        ),
                      ),
                      const SizedBox(height: 16),
                      TextButton.icon(
                        onPressed: () {
                          final name = _nameController.text.isEmpty
                              ? 'No hay nombre ingresado'
                              : 'Nombre ingresado: ${_nameController.text}';
                          final email = _emailController.text.isEmpty
                              ? 'No hay correo ingresado'
                              : 'Correo ingresado: ${_emailController.text}';
                          final password = _passwordController.text.isEmpty
                              ? 'No hay contraseña ingresada'
                              : 'Contraseña ingresada';
                          _speak('$name. $email. $password.');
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
