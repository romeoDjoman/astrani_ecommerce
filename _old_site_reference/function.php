<?PHP 

# Function récuperation adresse ip
function getIp(){
  if(!empty($_SERVER['HTTP_CLIENT_IP'])){
    $ip = $_SERVER['HTTP_CLIENT_IP'];
  }elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])){
    $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
  }else{
    $ip = $_SERVER['REMOTE_ADDR'];
  }
   return $ip;
}
$identifiant=getIp();


# Function Trois chiffres tarif
$ok=1000;
function prixMill($ok){
  $str="";
  $long =strlen($ok)-1;

  for($i = $long ; $i>=0; $i--)
  {
  $j=$long -$i;
      if( ($j%3 == 0) && $j!=0)
  { $str= " ".$str;   }
  $p= $ok[$i];

   $str = $p.$str;
   }
   return $str;
}

# Function Enleve radical
function Radival_delete($radical){
 $res_radical=str_replace('all-', '', $radical);
 $res_res_radical=str_replace('-', ' ', $res_radical);
 return $res_res_radical;
}

# Mettre a jour le nombre d'items dans le panier
function updateCartItemCountInSession($db, $sessionId, $userId) {
  try {
      $sql = "SELECT SUM(quantity) as total_items FROM cart_items WHERE session_id = :session_id";
      $params = [':session_id' => $sessionId];
      if ($userId) {
          $sql .= " AND (user_id = :user_id OR user_id IS NULL)"; // Prend en compte le panier invité si l'utilisateur vient de se logger
           $params[':user_id'] = $userId;
      } else {
          $sql .= " AND user_id IS NULL";
      }
      $stmt = $db->prepare($sql);
      $stmt->execute($params);
      $count = $stmt->fetchColumn();
      return $_SESSION['cart_item_count'] = (int)$count;
  } catch (PDOException $e) {
      error_log("Erreur updateCartItemCountInSession: " . $e->getMessage());
      // Ne pas bloquer l'utilisateur pour ça, mais le logguer
  }
}

# Recupere Currency
/**
 * Convertit un prix de la devise de base (XOF) vers la devise sélectionnée en session.
 * Formate également le prix pour l'affichage.
 *
 * @param float|int|string|null $priceInBaseCurrency Le prix en XOF (devise de base).
 * @param int $decimals Nombre de décimales souhaitées.
 * @param string $decimalSeparator Séparateur décimal.
 * @param string $thousandSeparator Séparateur milliers.
 *
 * @return string Le prix formaté dans la devise de session.
 */
function convertAndFormatPrice($priceInBaseCurrency, int $decimals = 2, string $decimalSeparator = ',', string $thousandSeparator = ' ') : string {
  // Récupérer les infos de la devise depuis la session (avec valeurs par défaut XOF)
  $targetCode = $_SESSION['currency_code'] ?? 'XOF';
  $targetSymbol = $_SESSION['currency_symbol'] ?? 'FCFA';
  // IMPORTANT: Le taux stocké est 1 XOF = X taux * AUTRE_DEVISE
  // Donc pour convertir XOF vers AUTRE_DEVISE, on MULTIPLIE par le taux stocké
  $exchangeRate = $_SESSION['exchange_rate'] ?? 1.0;

  if ($priceInBaseCurrency === null) {
      $convertedPrice = 0.0;
  } else {
      $priceInBaseCurrency = floatval($priceInBaseCurrency);
      $convertedPrice = $priceInBaseCurrency * $exchangeRate;
  }

  $formatted_price = number_format($convertedPrice, $decimals, $decimalSeparator, $thousandSeparator);

  // Retourner le prix formaté avec le symbole
  return htmlspecialchars($formatted_price . ' ' . $targetSymbol);
}

# Format price
/**
 * Formats a numeric value as a price string.
 *
 * @param float|int|string|null $price The price to format.
 * @param string $currencySymbol The currency symbol (e.g., €, $, FCFA). Defaults to "€".
 * @param int $decimals The number of decimal places to display. Defaults to 2.
 * @param string $decimalSeparator The decimal separator. Defaults to ",".
 * @param string $thousandSeparator The thousand separator. Defaults to " ".
 *
 * @return string The formatted price string.  Returns "0,00 €" if $price is NULL.
 */
function formatPrice(float|int|string|null $price, string $currencySymbol = '€', int $decimals = 2, string $decimalSeparator = ',', string $thousandSeparator = ' ') : string {
    if ($price === null) {
        return number_format(0, $decimals, $decimalSeparator, $thousandSeparator) . ' ' . htmlspecialchars($currencySymbol); // Gérer le cas NULL, formater 0 par défaut
    }

    $price = floatval($price); // S'assurer que c'est un nombre

    $formatted_price = number_format($price, $decimals, $decimalSeparator, $thousandSeparator);

    return htmlspecialchars($formatted_price . ' ' . $currencySymbol); // Sécurité XSS et symbole après le prix
}

# Function pour injecter les tags de tracking dans le code HTML
/**
 * IMPORTANT : N'échappe PAS le code snippet, car il doit être injecté tel quel.
 * Assurez-vous que seuls les administrateurs de confiance peuvent ajouter/modifier les tags.
 *
 * @param string $placement ('head', 'body_start', 'body_end')
 * @param PDO|mysqli $db_conn L'objet de connexion à la BDD.
 * @return void
 */
function inject_tracking_tags(string $placement, $db_conn): void {
    if (!$db_conn || !in_array($placement, ['head', 'body_start', 'body_end'])) {
        return; // Ne rien faire si connexion ou placement invalide
    }

    try {
        $sql = "SELECT code_snippet FROM tracking_tags
                WHERE is_active = 1 AND placement = :placement
                ORDER BY sort_order ASC";
        $stmt = $db_conn->prepare($sql);
        $stmt->bindParam(':placement', $placement, PDO::PARAM_STR);
        $stmt->execute();

        while ($tag = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo $tag['code_snippet'] . "\n"; // Injecter le code brut + saut de ligne
        }

    } catch (PDOException $e) {
         error_log("Erreur injection tag pour placement '{$placement}': " . $e->getMessage());
         // Ne pas afficher d'erreur à l'utilisateur public
    }
}

#Recuperation de symbol
function getCurrencySymbolFromFormattedPrice(string $formattedPrice): string {
    if (preg_match('/[\s]([^\s]+)$/', $formattedPrice, $matches)) {
        return $matches[1]; // Capturer le dernier mot (le symbole)
    } else {
        return ''; // Retourner une chaîne vide si aucun symbole n'est trouvé
    }
}

#Recuperer la valeur numérique d'un prix formaté
function getNumericValueFromFormattedPrice(string $formattedPrice): ?float {
    // 1. Enlever tous les caractères non numériques, sauf la virgule (ou le point)
    $numericString = preg_replace('/[^0-9,.]/', '', $formattedPrice);

    // 2. Remplacer la virgule par un point (si la virgule est le séparateur décimal)
    $numericString = str_replace(',', '.', $numericString);

    // 3. Convertir en float
    $floatValue = filter_var($numericString, FILTER_VALIDATE_FLOAT);

    // 4. Vérifier si la conversion a réussi
    if ($floatValue === false) {
        return null; // Retourner null si la conversion a échoué (format invalide)
    }

    return $floatValue;
}


/**
 * Extrait le premier numéro d'une chaîne de chiffres séparés par des virgules,
 * et retire le signe "+" s'il est présent.
 *
 * @param string|null $numbersString La chaîne de chiffres séparés par des virgules.
 * @return string|null Le premier numéro sans "+" ou null si invalide.
 */
function getFirstNumberAndRemovePlus(?string $numbersString): ?string {
    if (empty($numbersString)) {
        return null;
    }

    // Nettoyage de la chaîne : supprime les espaces, tabulations, etc.
    $numbersString = preg_replace('/\s+/', '', $numbersString);

    // Découper en utilisant la virgule
    $numbersArray = explode(',', $numbersString);

    if (empty($numbersArray[0])) {
        return null;
    }

    // Retirer le "+" s'il est au début
    $firstNumber = ltrim($numbersArray[0], '+');

    // Vérifier si le résultat est bien numérique
    if (!ctype_digit($firstNumber)) {
        return null;
    }

    return $firstNumber;
}


?>
