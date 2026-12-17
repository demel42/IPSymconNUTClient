<?php

declare(strict_types=1);

trait NUTClientLocalLib
{
    public static $IS_NOSERVICE = IS_EBASE + 10;
    public static $IS_UPSIDUNKNOWN = IS_EBASE + 11;

    private function GetFormStatus()
    {
        $formStatus = $this->GetCommonFormStatus();

        $formStatus[] = ['code' => self::$IS_NOSERVICE, 'icon' => 'error', 'caption' => 'Instance is inactive (no service)'];
        $formStatus[] = ['code' => self::$IS_UPSIDUNKNOWN, 'icon' => 'error', 'caption' => 'Instance is inactive (ups-id unknown)'];

        return $formStatus;
    }

    public static $STATUS_INVALID = 0;
    public static $STATUS_VALID = 1;
    public static $STATUS_RETRYABLE = 2;

    private function CheckStatus()
    {
        switch ($this->GetStatus()) {
            case IS_ACTIVE:
                $class = self::$STATUS_VALID;
                break;
            case self::$IS_NOSERVICE:
                $class = self::$STATUS_RETRYABLE;
                break;
            default:
                $class = self::$STATUS_INVALID;
                break;
        }

        return $class;
    }

    public static $NUTC_STATUS_OL = 0;
    public static $NUTC_STATUS_OB = 1;
    public static $NUTC_STATUS_LB = 2;
    public static $NUTC_STATUS_HB = 3;
    public static $NUTC_STATUS_RB = 4;
    public static $NUTC_STATUS_CHRG = 5;
    public static $NUTC_STATUS_DISCHRG = 6;
    public static $NUTC_STATUS_BYPASS = 7;
    public static $NUTC_STATUS_CAL = 8;
    public static $NUTC_STATUS_OFF = 9;
    public static $NUTC_STATUS_OVER = 10;
    public static $NUTC_STATUS_TRIM = 11;
    public static $NUTC_STATUS_BOOST = 12;
    public static $NUTC_STATUS_FSD = 13;
    public static $NUTC_STATUS_UNKNOWN = 14;

    // Definition der Variablenprofile des Moduls (auch Grundlage der Darstellungen)
    private function ModuleVarProfile(string $ident)
    {
        switch ($ident) {
            case 'NUTC.sec':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' s',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => 'Clock',
                    'associations' => [],
                ];
                break;
            case 'NUTC.Percent':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' %',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            case 'NUTC.Status':
                $associations = [
                    ['Wert' => self::$NUTC_STATUS_OL,      'Name' => $this->Translate('on line'), 'Farbe' => 0x008000],
                    ['Wert' => self::$NUTC_STATUS_OB,      'Name' => $this->Translate('on battery'), 'Farbe' => 0xFFA500],
                    ['Wert' => self::$NUTC_STATUS_LB,      'Name' => $this->Translate('low battery'), 'Farbe' => 0xEE0000],
                    ['Wert' => self::$NUTC_STATUS_HB,      'Name' => $this->Translate('high battery'), 'Farbe' => -1],
                    ['Wert' => self::$NUTC_STATUS_RB,      'Name' => $this->Translate('battery needs replacement'), 'Farbe' => 0xFFFF00],
                    ['Wert' => self::$NUTC_STATUS_CHRG,    'Name' => $this->Translate('battery is charging'), 'Farbe' => -1],
                    ['Wert' => self::$NUTC_STATUS_DISCHRG, 'Name' => $this->Translate('battery is discharging'), 'Farbe' => -1],
                    ['Wert' => self::$NUTC_STATUS_BYPASS,  'Name' => $this->Translate('bypass circuit activated'), 'Farbe' => -1],
                    ['Wert' => self::$NUTC_STATUS_CAL,     'Name' => $this->Translate('is calibrating'), 'Farbe' => -1],
                    ['Wert' => self::$NUTC_STATUS_OFF,     'Name' => $this->Translate('offline'), 'Farbe' => 0xFF00FF],
                    ['Wert' => self::$NUTC_STATUS_OVER,    'Name' => $this->Translate('overloaded'), 'Farbe' => 0xFF00FF],
                    ['Wert' => self::$NUTC_STATUS_TRIM,    'Name' => $this->Translate('trimming incoming voltage'), 'Farbe' => -1],
                    ['Wert' => self::$NUTC_STATUS_BOOST,   'Name' => $this->Translate('boosting incoming voltage'), 'Farbe' => -1],
                    ['Wert' => self::$NUTC_STATUS_FSD,     'Name' => $this->Translate('forced shutdown'), 'Farbe' => 0xFFA500],
                    ['Wert' => self::$NUTC_STATUS_UNKNOWN, 'Name' => $this->Translate('unknown state'), 'Farbe' => -1],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => '',
                    'associations' => $associations,
                ];
                break;
            case 'NUTC.Frequency':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' Hz',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            case 'NUTC.Temperature':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' °C',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => 'Temperature',
                    'associations' => [],
                ];
                break;
            case 'NUTC.Voltage':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' V',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            case 'NUTC.Current':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' A',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            case 'NUTC.Capacity':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' Ah',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            case 'NUTC.Power':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' W',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            default:
                $def = false;
                break;
        }
        return $def;
    }

    private function ModuleVarProfileNames()
    {
        return [
            'NUTC.sec',
            'NUTC.Percent',
            'NUTC.Status',
            'NUTC.Frequency',
            'NUTC.Temperature',
            'NUTC.Voltage',
            'NUTC.Current',
            'NUTC.Capacity',
            'NUTC.Power',
        ];
    }

    private function InstallVarProfiles(bool $reInstall = false)
    {
        if ($reInstall) {
            $this->SendDebug(__FUNCTION__, 'reInstall=' . $this->bool2str($reInstall), 0);
        }

        $idents = $this->ModuleVarProfileNames();
        foreach ($idents as $ident) {
            $def = $this->ModuleVarProfile($ident);
            $this->CreateVarProfile($ident, $def['varType'], $def['suffix'], $def['min'], $def['max'], $def['stepSize'], $def['digits'], $def['icon'], $def['associations'], $reInstall);
        }
    }

    // Darstellung statt Variablenprofil (aufgerufen von CommonMaintainVariable(), nur wenn Darstellungen gewählt sind)
    private function ModuleMaintainVariable(string $ident, string $profile, bool $withAction)
    {
        // Laufzeit in Sekunden als Dauer: s, ab 1 Minute in min, ab 1 Stunde in h
        if ($profile == 'NUTC.sec') {
            $intervals = [];
            $steps = [
                [0, 60, 1, ' s', 0],
                [60, 3600, 60, ' min', 0],
                [3600, 1e15, 3600, ' h', 1],
            ];
            foreach ($steps as $step) {
                $intervals[] = [
                    'IntervalMinValue'   => (float) $step[0],
                    'IntervalMaxValue'   => (float) $step[1] - 0.000001,
                    'ConstantActive'     => false,
                    'ConstantValue'      => '',
                    'ConversionFactor'   => $step[2],
                    'PrefixActive'       => false,
                    'PrefixValue'        => '',
                    'SuffixActive'       => true,
                    'SuffixValue'        => $step[3],
                    'DigitsActive'       => true,
                    'DigitsValue'        => $step[4],
                    'IconActive'         => false,
                    'IconValue'          => '',
                    'ColorActive'        => false,
                    'ColorValue'         => -1,
                    'ContentColorActive' => false,
                    'ContentColorValue'  => -1,
                ];
            }
            return [
                'PRESENTATION'     => VARIABLE_PRESENTATION_VALUE_PRESENTATION,
                'SUFFIX'           => ' s',
                'ICON'             => 'Clock',
                'INTERVALS_ACTIVE' => true,
                'INTERVALS'        => json_encode($intervals),
            ];
        }

        $def = $this->ModuleVarProfile($profile);
        if ($def == false) {
            return null;
        }
        return $this->VarProfile2Presentation($def, $withAction);
    }
}
