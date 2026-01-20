<?php

function getPinyinSlug( $strTitle ) {
	// Load Chinese character dictionary
	global $dictPinyin;
		
	$strRet = '';
	
	$PSL = get_option( 'slug_length', 100 );
	
	$origStrTitle = $strTitle; // Save the original title<-------------------------------------------
	$containsChinese = false; // Setting a flag variable, the default is false, if the title contains Chinese characters it echoes true<-------------------

	if ( get_bloginfo( 'charset' ) !="UTF-8" ) {
		$strTitle = iconv( get_bloginfo( "charset" ), "UTF-8", $strTitle );
	}
	if ( $PSL>0 ) { 
		$strTitle=substr( $strTitle, 0, $PSL );
	}
	for ( $i = 0; $i < strlen( $strTitle ); $i++ ) {
		//Take 1 byte???
		$byte1st = ord( substr( $strTitle, $i, 1 ) );
		//If in range between 11100000 and 11101111 then it is a Chinese character in UTF-8
		if ( $byte1st >= 224 && $byte1st <= 239 ) {
			$containsChinese = true; // If the title contains Chinese characters will flag variable is set to true<-------------------------------------------
			
			//Grab the whole character, UTF-8 is a 3-byte Chinese character
			$fullChar = substr( $strTitle, $i, 3 ); $i+=2;
			//Find spelling in the dictionary; if it cannotfind the character, it will be ignored
			foreach ( $dictPinyin as $pinyin=>$val ) {
				if ( strpos( $val, $fullChar ) !== false ) {
						$strRet .= $pinyin;
					break;
				}
			}
		} else {
			/**
			 * fix to not ignore alphanumerical characters
			 * by [vanabel](https://github.com/vanabel)
			 * 
			 */
			$strRet .= preg_replace( '/[^A-Za-z0-9\-]/', '$0', chr( $byte1st ) );
		}
	}

	if (! $containsChinese ) { // If the title does not contain Chinese characters, return the previously saved original title<-----
		$strRet = $origStrTitle;
	} 
	
	return $strRet;
}


class SOPS_Load {

	function __construct() {

		global $sops;

		/* Set up an empty class for the global $sops object. */
		$sops = new stdClass;

		/* Load the functions files. */
		add_action( 'plugins_loaded', array( $this, 'includes' ) );

		
	}

	
	function includes() {

	

		/* add filter once the file has been included as per suggestion of Polylang Pro author - //github.com/senlin/so-pinyin-slugs/issues/6#issuecomment-284342159 */
		add_filter( 'sanitize_title', 'getPinyinSlug', 1 );

		/* Load the dictionary file. */
		global $dictPinyin;
        // var_dump(require __DIR__);
		$dictPinyin =   require __DIR__ .'/dictionary.php';
     
      
	}



}

$sops_load = new SOPS_Load();
