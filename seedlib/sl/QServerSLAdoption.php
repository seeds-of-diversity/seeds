<?php


include_once(SEEDLIB."google/GoogleSheets.php");
include_once(SEEDLIB."sl/QServerRosetta.php");

class QServerSLAdoption extends SEEDQ
{
    private $oSLDB, $oBucket;
    private $idSheet = "1gtHPJc8j7qZcGpGG62Njf6jhUL0NTjMnZK6FJUBnL9E";  // the adoptions priority sheet
    private $sBucketNS = "sladopt.readfromsheet";
    private $sBucketK  = "raKPcvPriorityCache";

    function __construct( SEEDAppSessionAccount $oApp, $raConfig = [] )
    {
        parent::__construct( $oApp, $raConfig );
        $this->oSLDB = new SLDBCollection($oApp, []);
        $this->oBucket = new SEEDMetaTable_StringBucket($this->oApp->kfdb);
    }

    function Cmd( $cmd, $parms )
    {
        $rQ = $this->GetEmptyRQ();

        list($bAccess,$rQ['sErr']) = $this->TestPerm($cmd, 'sladopt', 'SLCollection');
        if( !$bAccess ) goto done;

        switch( strtolower($cmd) ) {
            // Read the adoptions priority and reserved varieties google sheet.
            //   - to save google bandwidth this only reads from StringBucket. The updatesheet command reads the sheet and caches to StringBucket.
            // Note cmd with no hyphen is publicly readable (necessary because the Store has to read this.
            case 'sladopt.readfromsheet':
                $rQ = $this->readPriorityReservedSheet();
                $rQ['bHandled'] = true;
                break;

            // Read the adoptions priority and reserved varieties google sheet, and update the names and adoption columns.
            // Priority varieties are cached in StringBucket for faster readfromsheet
            case 'sladopt--updatesheet':
                $rQ = $this->updatePriorityReservedSheet();
                $rQ['bHandled'] = true;
                break;
        }

        done:
        return($rQ);
    }

    private function readPriorityReservedSheet()
    {
        $rQ = $this->GetEmptyRQ();
        $rQ['raOut']['raStats']['nCvFull']    = $this->oSLDB->GetCountAdoptions(['bFull'=>true]);
        $rQ['raOut']['raStats']['nCvPartial'] = $this->oSLDB->GetCountAdoptions(['bPartial'=>true]);
        $rQ['raOut']['raPriority'] = SEEDCore_ParseRangeStrToRA($this->oBucket->GetStr($this->sBucketNS, $this->sBucketK));
        $rQ['bOk'] = true;

        return($rQ);
    }

    private function updatePriorityReservedSheet()
    {
        $rQ = $this->GetEmptyRQ();

        $oQRosetta = new QServerRosetta($this->oApp);

        // Get the kPcv numbers
        list($oGoogleSheet,$sErr) = $this->getGoogleSheet($this->idSheet);
        if( !$oGoogleSheet ) {
            $rQ['sErr'] = $sErr;
            goto done;
        }
        $raG = $oGoogleSheet->GetRowsWithNamedColumns('priority');
        $raKPcv = array_column($raG,'cv');

        // Cache kPcv numbers in StringBucket for fast readfromsheet
        // N.B. this changes the order of the varieties in the list
        $this->oBucket->PutStr($this->sBucketNS,$this->sBucketK, SEEDCore_MakeRangeStr($raKPcv,false));

        // Write names and adoption amounts to sheet (only for human readability)
        // raKPcv is in sheet list order so write values back in that order
        $raG2 = [];
        foreach($raKPcv as $kPcv) {
            if(($kPcv = intval($kPcv)) && ($rQRosetta = $oQRosetta->Cmd('rosetta-cultivarinfo', ['kPcv'=>$kPcv, 'mode'=>'all']))) {
                $ra['name'] = "{$rQRosetta['raOut']['PxS']['S_psp']} : {$rQRosetta['raOut']['PxS']['P_name']}";
                $ra['adoption'] = floatval($rQRosetta['raOut']['fAdoption']);
            } else {
                $ra['name'] = "";
                $ra['adoption'] = "";
            }
            $raG2[] = $ra;
        }
        for($i=0; $i < count($raG2); ++$i) {
            $raRowData = ['name'=>$raG2[$i]['name'], 'adoption'=>$raG2[$i]['adoption']];
            $oGoogleSheet->WriteCellsWithNamedColumns('priority', $i, $raRowData);
        }

        $rQ['bOk'] = true;

        done:
        return($rQ);
    }

    private function getGoogleSheet(string $idSpreadsheet) : array
    {
        $oGoogleSheet = null;
        $sErr = "";

        if( $idSpreadsheet ) {
            $oGoogleSheet = new SEEDGoogleSheets_NamedColumns(
                        ['appName' => 'My PHP App',
                         'authConfigFname' => SEEDCONFIG_DIR."sod-public-outreach-info-e36071bac3b1.json",
                         'idSpreadsheet' => $idSpreadsheet] );
        } else {
            $sErr = "<div class='alert alert-warning'>Specify the google spreadsheet address and sheet name above</div>";
        }

        return([$oGoogleSheet,$sErr]);
    }
}
