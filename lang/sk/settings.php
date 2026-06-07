<?php

/**
 * @license    GPL 2 (https://www.gnu.org/licenses/gpl.html)
 *
 * @author Wizzard <wizzardsk@gmail.com>
 */
$lang['fck_preview']           = 'Skupina pre FCK náhľad';
$lang['guest_toolbar']         = 'Zobraziť panel nástrojov hosťom';
$lang['guest_media']           = 'Hosť môže odkazovať na mediálne súbory';
$lang['open_upload']           = 'Hosť môže nahrávať';
$lang['default_fb']            = 'Predvolený prístup k prehliadaniu súborov. Pri „none“ sa ACL neuplatňuje.';
$lang['openfb']                = 'Otvorené prehliadanie súborov. Dáva používateľovi prístup k celej štruktúre adresárov bez ohľadu na to, či má oprávnenia. Na nahrávanie sa ACL naďalej vzťahuje.';
$lang['dw_edit_display']       = 'Určuje, ktorí používatelia majú prístup k tlačidlu „DW Edit“. Možnosti: „all“ pre všetkých používateľov; „admin“ len pre správcov a manažérov; „none“ pre nikoho. Predvolené je „all“.';
$lang['dw_edit_display_o_all'] = 'all';
$lang['dw_edit_display_o_admin'] = 'admin';
$lang['dw_edit_display_o_none'] = 'none';
$lang['smiley_as_text']        = 'Zobrazovať smajlíkov ako text v CKEditore (v prehliadači sa budú stále zobrazovať ako obrázok)';
$lang['editor_bak']            = 'Uložiť zálohu do meta/&lt;namespace&gt;.ckgedit';
$lang['create_folder']         = 'Povoliť tlačidlo na vytvorenie priečinka v prehliadači súborov (y/n)';
$lang['dwedit_ns']             = 'Čiarkou oddelený zoznam menných priestorov a/alebo stránok, kde ckgedit automaticky prepne na natívny editor DokuWiki; akceptuje čiastočné zhody.';
$lang['acl_del']               = 'Predvolene (políčko nezaškrtnuté) môžu používatelia s oprávnením na nahrávanie odstraňovať mediálne súbory; ak je políčko zaškrtnuté, používateľ potrebuje na odstránenie z priečinka oprávnenie na odstránenie.';
$lang['auth_ci']               = 'Prihlasovacie ID používateľa nerozlišuje veľkosť písmen, čiže sa môžete prihlásiť ako USER aj user';
$lang['nix_style']             = 'Pre Windows servery (Vista a novšie). Toto nastavenie umožňuje pristupovať k data\media cez ckgedit\CKeditor\userfiles, ak boli v userfiles úspešne vytvorené odkazy na médiá a súbory';
$lang['direction']             = 'Nastaviť smer jazyka v CKEditore: <b>nocheck</b>: ckgedit nezmení predvolené nastavenie smeru; <b>dokuwiki</b>: aktuálny smer jazyka DokuWiki; <b>ltr</b>: zľava doprava; <b>rtl</b>: sprava doľava.';
$lang['scayt_auto']            = 'Nastaviť, či je kontrola pravopisu Scayt (počas písania) aktívna pri spustení. Predvolené je <code>off</code>; používateľ môže kontrolu pravopisu znova povoliť pre jednotlivé stránky. Ak chcete Scayt úplne odstrániť, vyberte <code>disable</code>. (Pozri <a href="https://www.dokuwiki.org/plugin:ckgedit:configuration#scayt_auto">ckgedit:configuration#scayt_auto</a>)';
$lang['scayt_auto_o_on']       = 'on';
$lang['scayt_auto_o_off']      = 'off';
$lang['scayt_auto_o_disable']  = 'disable';
$lang['scayt_lang']            = 'Nastaviť predvolený jazyk SCAYT.';
$lang['smiley_hack']           = 'Obnoviť URL pre smajlíkov CKEditora pri presune na nový server. Robí sa to po jednotlivých stránkach pri načítaní stránky na úpravu a uložení. Táto možnosť by mala byť normálne vypnutá.';
$lang['complex_tables']        = 'Použiť algoritmus zložitých tabuliek. Na rozdiel od štandardného spracovania tabuliek by mal dávať lepšie výsledky pri miešaní zložitých usporiadaní rowspan a colspan. Ale o niečo dlhší čas spracovania.';
$lang['duplicate_notes']       = 'Nastavte na true, ak používatelia vytvárajú viacero poznámok pod čiarou s rovnakým textom; potrebné na zabránenie poškodeniu poznámok.';
$lang['winstyle']              = 'Použiť priamu cestu k adresáru médií namiesto fckeditor/userfiles. Táto funkcia skopíruje <br />fckeditor/userfiles/.htaccess.security do data/media/.htaccess; ak nie, treba to urobiť ručne';
$lang['other_lang']            = 'Vaším predvoleným jazykom pre CKEditor je jazyk nastavený pre váš prehliadač. Tu však môžete zvoliť iný jazyk; je nezávislý od jazyka rozhrania DokuWiki.';
$lang['nofont_styling']        = 'Zobrazovať štýly písma v editore ako značky pluginu. Podrobnosti nájdete na stránke pluginu ckgedit na Dokuwiki.org.';
$lang['font_options']          = 'Odstrániť možnosti písma.';
$lang['color_options']         = 'Odstrániť možnosti farieb.';
$lang['alt_toolbar']           = 'Funkcie, ktoré sa majú odstrániť z panela nástrojov CKEditora.<br /><br /> Akékoľvek ďalšie funkcie možno odstrániť ich uvedením ako čiarkou oddeleného zoznamu v textovom poli:<br /><br />Bold, Italic, Underline, Strike, Subscript, Superscript, RemoveFormat, Find, Replace, SelectAll, Scayt, Image, Table, Tags, Link, Unlink, Format, Styles,TextColor, BGColor, NumberedList, BulletedList, Cut, Copy, Paste, PasteText, PasteFromWord, Undo, Redo, Source, Maximize, About.';
$lang['mfiles']                = 'Povoliť podporu mfile';
$lang['extra_plugins']         = 'Čiarkou oddelený zoznam ďalších pluginov CKEditora, ktoré sa majú pridať na panel nástrojov. Podrobnosti nájdete na <a href=\'https://www.dokuwiki.org/plugin:ckgedit:configuration#extra_plugins\'>konfiguračnej stránke</a> pluginu ckgedit';
$lang['allow_ckg_filebrowser'] = 'Vyberte, ktoré prehliadače súborov/médií môžu používatelia použiť';
$lang['default_ckg_filebrowser'] = 'Vyberte, ktorý prehliadač súborov/médií je predvolený. Toto bude prepísané, ak vybraný prehliadač nie je povolený';
$lang['htmlblock_ok']          = 'Pri použití blokov <code>HTML_BLOCK</code> musí byť povolené buď toto nastavenie, alebo možnosť <code>htmlok</code> DokuWiki. Nepredstavuje rovnakú úroveň bezpečnostného rizika ako <code>htmlok</code>. Napriek tomu by sa malo používať len v dôveryhodnom používateľskom prostredí, nie v otvorenej wiki.';
$lang['dblclk']                = 'Nastavte na <code>off</code> na vypnutie funkcie dvojkliku, ktorá umožňuje úpravu sekcií pomocou editora DokuWiki (pozri: <a href=\'https://www.dokuwiki.org/plugin:ckgedit#direct_access_to_dokuwiki_editor\'>direct_access_to_dokuwiki_editor</a>)';
$lang['preserve_enc']          = 'Zachovať kódovanie URL v adresách, keď je aktívna možnosť deaccent v DokuWiki.';
$lang['gui']                   = 'Vyberte GUI CKEditora.';
$lang['rel_links']             = 'Aktivovať podporu relatívnych interných a obrázkových odkazov';
$lang['style_sheet']           = 'Použiť alternatívny štýl pre okno úprav CKEditora. Viac informácií nájdete v <b>nástroji CSS pre editor CKEditor</b> v časti <em>Additional Plugins</em> na stránke <code>Admin</code>. Alebo pozri stránku pluginu ckgedit.';
$lang['imgpaste']              = 'Ak je nainštalovaný plugin imgpaste, použiť na pomenovanie uložených obrázkov systém pomenovania imgpaste.';
