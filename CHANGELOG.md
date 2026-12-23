# Versions-Historie

- 2.0.1 @ 23.12.2026 15:43
  - Neu: Passwort im Formular verdeckt, mit _einblenden_ lesbar
  - Änderung: Schaltflächen _Modul-Informationen_ und _Ressourcenverbrauch_ nur noch im Panel „Protokollierung und Debug“
  - interne Änderungen
    - Übersetzungsdateien: eindeutige Gliederungs-Marker (gültiges JSON)
  - update submodule CommonStubs
    - Panel „Protokollierung und Debug“ mit Modul-Informationen/Ressourcenverbrauch, verdeckte Felder mit _einblenden_, Zuordnung des WebHooks prüfbar, Datenfluss-Helfer, Listen im Formular (Referenzen, Ressourcenverbrauch) 5 bis 20 Zeilen hoch

- 2.0 @ 20.12.2026 09:30
  - Änderung: Umstellung auf die Basisklasse `IPSModuleStrict`
    - die Statusvariablen sind schreibgeschützt, `SetValue()` aus eigenen Skripten ist nicht mehr möglich
  - Änderung: Mindestversion Symcon 8.2
  - interne Änderungen
  - update submodule CommonStubs
    - Unterstützung von `IPSModuleStrict`

- 1.16 @ 18.12.2026 15:00
  - Neu: optional Darstellungen statt Variablenprofilen (ab Symcon 9.0; Voreinstellung bei neuen Instanzen); bei Darstellungen werden keine Variablenprofile mehr angelegt, nicht mehr benutzte lassen sich im Experten-Bereich löschen
  - Neu: bei Darstellungen Laufzeit (Akku) als Dauer in s, min bzw. h
  - Änderung: Konfigurationsformular: Panel „Protokollierung und Debug“ (Passwort unmaskiert im Debug), Modul-Informationen und Ressourcenverbrauch im Experten-Bereich, Version in der Kopfzeile
  - Änderung: Variablenprofile werden erst beim Übernehmen der Konfiguration angelegt
  - Änderung: Mindestversion Symcon 8.0
  - Fix: Liste der Variablenprofile in der Dokumentation
  - Änderung: Voreinstellung „Darstellungen statt Variablenprofilen“ jetzt über `Migrate()`: bestehende Instanzen behalten beim Update verlässlich die Variablenprofile, neue Instanzen erhalten Darstellungen
  - update submodule CommonStubs
    - Darstellungen statt Variablenprofilen
    - Formular: Panel „Protokollierung und Debug“, Modul-Informationen als Dialog und auch im Debug
    - Darstellungen: negative Werte in roter Schrift, Wertanzeige mit Abstufung der Einheit bzw. als Dauer (DurationPresentation())
    - Prüfung von Werten gegen die Profil-Definition auch ohne angelegtes Variablenprofil
    - ApiCallCollect(): wechselnde Zahlen im Fehlertext von curl vereinheitlicht
    - Darstellungen: Hilfsfunktion für eine Datenrate mit Abstufung der Einheit
    - bestehende Instanzen behalten beim Update die Variablenprofile (über `Migrate()`)

- 1.15 @ 07.12.2026 12:17
  - Änderung: das Passwort lässt sich im Panel „Information“ für eine begrenzte Zeit im Debug einblenden (sonst weiterhin maskiert)
  - Fix: Schreibfehler in der Dokumentation
  - Änderung: README: Hinweis, dass LOGIN/LOGOUT nur für den einzelnen Aufruf gelten
  - update submodule CommonStubs
    - MaskSecrets(), optional unmaskierte Ausgabe im Panel „Information“
    - GetOAuthState(), CheckOAuthState(), ClearOAuthState(), UnregisterOAuth()
    - Fix UnregisterHook()

- 1.14.1 @ 29.11.2026 17:43
  - interne Änderungen
    - GitHub-Action (Style-Check) entfernt
  - update submodule CommonStubs
    - Fix: _GetArrayElem()_ liefert den Default, wenn die Daten kein Array sind
    - GitHub-Action und Submodul .style entfernt

- 1.14 @ 29.11.2026 15:03
  - Fix: Behandlung von Abbruch des Datenempfangs (unvollständige Antwort wird als Fehler gewertet)
  - Fix: Timer wurde nach Systemstart auch bei deaktivierter bzw. ungültig konfigurierter Instanz gestartet
  - Fix: bei nicht erreichbarem NUT-Server beim Übernehmen der Konfiguration wurde der Timer nicht gestartet (keine automatische Wiederaufnahme)
  - Fix: Absturz (TypeError) bei Kommunikationsfehlern in ExecuteSet/ExecuteCmd/ExecuteLogin/ExecuteLogout sowie nach fehlgeschlagenem Senden
  - Fix: Status-Variable wurde bei Verbindungsfehler nicht auf "unbekannt" gesetzt
  - Fix: Typumwandlung der vordefinierten Datenpunkte entfiel bei Verwendung eines Umrechnungs-Scripts
  - Fix: zusätzliche Datenpunkte wurden ohne Typumwandlung bzw. mit falschem Variablentyp gesetzt
  - Fix: Rückgabe "0" des Umrechnungs-Scripts wurde ignoriert (nur leere Ausgabe bedeutet "keine Umrechnung")
  - Fix: Boolean-Datenpunkte: "no"/"off"/"false" werden als false erkannt
  - Änderung: Passwort wird nicht mehr im Debug ausgegeben

- 1.13 @ 11.05.2026 15:02
  - Fix: Änderung von deprecated php code
  - update submodule CommonStubs

- 1.12 @ 28.03.2026 09:55
  - Fix: Anpassung für IPS 9
  - update submodule CommonStubs

- 1.11 @ 02.01.2025 14:28
  - interne Änderung
  - update submodule CommonStubs

- 1.10 @ 06.02.2024 09:46
  - Verbesserung: Angleichung interner Bibliotheken anlässlich IPS 7
  - update submodule CommonStubs

- 1.9 @ 03.11.2023 11:06
  - Neu: Ermittlung von Speicherbedarf und Laufzeit (aktuell und für 31 Tage) und Anzeige im Panel "Information"
  - update submodule CommonStubs

- 1.8 @ 30.06.2023 09:28
  - Fix: bessere Absicherung ggü. fehlenden Daten
  - Vorbereitung auf IPS 7 / PHP 8.2
  - update submodule CommonStubs
    - Absicherung bei Zugriff auf Objekte und Inhalte

- 1.7.1 @ 07.10.2022 13:59
  - update submodule CommonStubs
    Fix: Update-Prüfung wieder funktionsfähig

- 1.7 @ 07.07.2022 10:04
  - Verbesserung: IPS-Status wird nur noch gesetzt, wenn er sich ändert
  - README.md korrigiert

- 1.6.1 @ 15.06.2022 11:14
  - Fix: undefinierte Variable 'msec'
    nur bei unvollständiger Konfiguration (fehlgeschlagenem 'CheckConfiguration')
  - Fix: fehlende Übersetzung (Status "CAL")
  - Fix: Angabe der Kompatibilität auf 6.2 korrigiert

- 1.6 @ 11.06.2022 18:33
  - Fix: Variablenprofile wurden nicht mehr angelegt
  - update submodule CommonStubs
    Fix: Ausgabe des nächsten Timer-Zeitpunkts
  - einige Funktionen (GetFormElements, GetFormActions) waren fehlerhafterweise "protected" und nicht "private"
  - interne Funktionen sind nun entweder private oder nur noch via IPS_RequestAction() erreichbar

- 1.5.4 @ 17.05.2022 15:38
  - update submodule CommonStubs
    Fix: Absicherung gegen fehlende Objekte

- 1.5.3 @ 10.05.2022 15:06
  - update submodule CommonStubs
  - SetLocation() -> GetConfiguratorLocation()
  - weitere Absicherung ungültiger ID's

- 1.5.2 @ 06.05.2022 11:39
  - IPS-Version ist nun minimal 6.0
  - Überlagerung von Translate und Aufteilung von locale.json in 3 translation.json (Modul, libs und CommonStubs)
  - diverse interne Änderungen
  - auto. re-aktivieren, wenn die Verbinung vom NUT-Server verloren ging (IS_NOSERVICE ist nun STATUS_RETRYABLE)

- 1.5.1 @ 01.05.2022 17:31
  - Fix zu 1.5 (Error-Codes doppelt verwendet)
  - TestAccess() setzt ggfs. Status wieder auf "aktiv"

- 1.5 @ 26.04.2022 16:34
  - Anpassungen an IPS 6.2 (Prüfung auf ungültige ID's)
  - IPS-Version ist nun minimal 6.0
  - Anzeige der Referenzen der Instanz incl. Statusvariablen und Instanz-Timer
  - Implememtierung einer Update-Logik
  - diverse interne Änderungen

- 1.4 @ 14.07.2021 17:39
  - automatische Wiederholung, wenn die Verbindung zum NUTServer nicht funktioniert
  - Schalter "Instanz ist deaktiviert" umbenannt in "Instanz deaktivieren"

- 1.3 @ 07.03.2021 14:53
  - PHP_CS_FIXER_IGNORE_ENV=1 in github/workflows/style.yml eingefügt
  - Reihenfolgde der Auswertung der Stati nach Relevanz korrigiert, zweitrangige Stati werden als im Feld 'Statuszusatz' ausgegeben
  - Test des Profils 'NUTC.Status' angepasst - bitte vor dem Update Profil löschen

- 1.2 @ 26.07.2020 14:49
  - LICENSE.md hinzugefügt
  - intere Funktionen sind nun "private"
  - define's durch statische Klassen-Variablen ersetzt
  - lokale Funktionen aus common.php in locale.php verlagert

- 1.1 @ 02.02.2020 17:52
  - verbesserte Behandlung wenn der NUT-server nicht erreichbar ist

- 1.0 @ 08.01.2020 18:09
  - Initiale Version
