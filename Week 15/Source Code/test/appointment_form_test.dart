import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:appointment_reminder_week13/main.dart';

void main() {
  group('Appointment Form Tests', () {
    testWidgets('Displays validation error when required fields are empty', (
      WidgetTester tester,
    ) async {
      await tester.pumpWidget(
        MaterialApp(
          home: Builder(
            builder: (context) => Scaffold(
              body: TextButton(
                onPressed: () {
                  showDialog(
                    context: context,
                    builder: (_) => const AppointmentFormDialog(),
                  );
                },
                child: const Text('Open form'),
              ),
            ),
          ),
        ),
      );

      await tester.tap(find.text('Open form'));
      await tester.pumpAndSettle();

      await tester.tap(find.widgetWithText(FilledButton, 'Create appointment'));

      // Process the form's setState() validation update.
      await tester.pump();

      expect(
        find.text('Complete the name, service, and destination fields.'),
        findsOneWidget,
      );
    });

    testWidgets('Accepts valid appointment details', (
      WidgetTester tester,
    ) async {
      Future<Map<String, dynamic>?>? result;

      await tester.pumpWidget(
        MaterialApp(
          home: Builder(
            builder: (context) => Scaffold(
              body: TextButton(
                onPressed: () {
                  result = showDialog<Map<String, dynamic>>(
                    context: context,
                    builder: (_) => const AppointmentFormDialog(),
                  );
                },
                child: const Text('Open form'),
              ),
            ),
          ),
        ),
      );

      await tester.tap(find.text('Open form'));
      await tester.pumpAndSettle();

      await tester.enterText(find.byType(TextField).at(0), 'Test Student');

      await tester.enterText(find.byType(TextField).at(1), 'Consultation');

      await tester.enterText(find.byType(TextField).at(2), 'test@example.com');

      await tester.tap(find.widgetWithText(FilledButton, 'Create appointment'));

      await tester.pumpAndSettle();

      expect(result, isNotNull);

      final submittedData = await result!;

      expect(submittedData, isNotNull);
      expect(submittedData!['name'], 'Test Student');
      expect(submittedData['service'], 'Consultation');
      expect(submittedData['destination'], 'test@example.com');
    });
  });
}
