<?php

use App\Models\Temple;
use Illuminate\Database\Migrations\Migration;

/**
 * One-time content: 30 well-known temples and tirths of Gujarat, in English,
 * Hindi and Gujarati. Darshan timings are left empty on purpose (they change
 * by season and festival; wrong timings would mislead) and photos are added
 * in Admin → Temples. Safe to run again: a temple with the same English name
 * is skipped.
 */
return new class extends Migration
{
    private static function t(string $en, string $hi, string $gu): array
    {
        return ['en' => $en, 'hi' => $hi, 'gu' => $gu];
    }

    private function temples(): array
    {
        $t = self::t(...);

        return [
            [
                'type' => 'jyotirlinga',
                'name' => $t('Shri Somnath Jyotirlinga', 'श्री सोमनाथ ज्योतिर्लिंग', 'શ્રી સોમનાથ જ્યોતિર્લિંગ'),
                'location' => $t('Prabhas Patan, Gir Somnath', 'प्रभास पाटन, गिर सोमनाथ', 'પ્રભાસ પાટણ, ગીર સોમનાથ'),
                'deity' => $t('Bhagwan Shiva', 'भगवान शिव', 'ભગવાન શિવ'),
                'about' => $t(
                    'The first of the twelve Jyotirlingas, on the seashore at Prabhas Patan. The temple was destroyed and rebuilt many times through history; the present temple was rebuilt after Independence and opened in 1951. The evening aarti by the sea and the light-and-sound show are much loved by pilgrims.',
                    'बारह ज्योतिर्लिंगों में प्रथम, प्रभास पाटन में समुद्र तट पर स्थित। इतिहास में यह मंदिर कई बार तोड़ा गया और फिर से बनाया गया; वर्तमान मंदिर स्वतंत्रता के बाद पुनः बना और 1951 में खुला। समुद्र किनारे की संध्या आरती और लाइट-एंड-साउंड शो भक्तों को बहुत प्रिय है।',
                    'બાર જ્યોતિર્લિંગોમાં પ્રથમ, પ્રભાસ પાટણમાં દરિયા કિનારે આવેલું. ઇતિહાસમાં આ મંદિર અનેક વાર તોડાયું અને ફરી બંધાયું; હાલનું મંદિર આઝાદી પછી ફરી બંધાયું અને 1951માં ખુલ્યું. દરિયા કિનારે સંધ્યા આરતી અને લાઇટ-એન્ડ-સાઉન્ડ શો ભક્તોને ખૂબ પ્રિય છે.'
                ),
                'best_time' => $t('Shravan month, Maha Shivratri, Kartik Purnima fair', 'श्रावण मास, महाशिवरात्रि, कार्तिक पूर्णिमा मेला', 'શ્રાવણ માસ, મહાશિવરાત્રિ, કાર્તિકી પૂનમનો મેળો'),
            ],
            [
                'type' => 'char_dham',
                'name' => $t('Shri Dwarkadhish Temple (Jagat Mandir)', 'श्री द्वारकाधीश मंदिर (जगत मंदिर)', 'શ્રી દ્વારકાધીશ મંદિર (જગત મંદિર)'),
                'location' => $t('Dwarka, Devbhumi Dwarka', 'द्वारका, देवभूमि द्वारका', 'દ્વારકા, દેવભૂમિ દ્વારકા'),
                'deity' => $t('Bhagwan Shri Krishna (Dwarkadhish)', 'भगवान श्रीकृष्ण (द्वारकाधीश)', 'ભગવાન શ્રીકૃષ્ણ (દ્વારકાધીશ)'),
                'about' => $t(
                    'One of the four Char Dham and one of the seven sacred cities (Sapta Puri), on the bank of the Gomti where it meets the sea. Shri Krishna is worshipped here as the King of Dwarka. The tall flag (dhaja) on the five-storey shikhar is changed several times every day as an offering by devotees.',
                    'चार धामों में से एक और सात पवित्र पुरियों (सप्त पुरी) में से एक, गोमती और समुद्र के संगम पर। यहाँ श्रीकृष्ण की द्वारका के राजा के रूप में पूजा होती है। पाँच मंज़िला शिखर पर लहराती ध्वजा भक्तों की ओर से प्रतिदिन कई बार बदली जाती है।',
                    'ચાર ધામમાંનું એક અને સાત પવિત્ર પુરીઓ (સપ્ત પુરી)માંની એક, ગોમતી અને દરિયાના સંગમે. અહીં શ્રીકૃષ્ણની દ્વારકાના રાજા તરીકે પૂજા થાય છે. પાંચ માળના શિખર પરની ધજા ભક્તો તરફથી રોજ અનેક વાર બદલાય છે.'
                ),
                'best_time' => $t('Janmashtami, Holi (Phuldol), Sharad Purnima', 'जन्माष्टमी, होली (फूलडोल), शरद पूर्णिमा', 'જન્માષ્ટમી, હોળી (ફૂલડોલ), શરદ પૂનમ'),
            ],
            [
                'type' => 'jyotirlinga',
                'name' => $t('Shri Nageshwar Jyotirlinga', 'श्री नागेश्वर ज्योतिर्लिंग', 'શ્રી નાગેશ્વર જ્યોતિર્લિંગ'),
                'location' => $t('Between Dwarka and Bet Dwarka, Devbhumi Dwarka', 'द्वारका और बेट द्वारका के बीच, देवभूमि द्वारका', 'દ્વારકા અને બેટ દ્વારકા વચ્ચે, દેવભૂમિ દ્વારકા'),
                'deity' => $t('Bhagwan Shiva', 'भगवान शिव', 'ભગવાન શિવ'),
                'about' => $t(
                    'Revered as one of the twelve Jyotirlingas, the "lord of serpents" who protects devotees from all poison. The Shivling is in an underground sanctum, and a large seated statue of Shiva stands in the temple grounds. Pilgrims to Dwarka usually visit Nageshwar and Bet Dwarka on the same day.',
                    'बारह ज्योतिर्लिंगों में से एक के रूप में पूजित, "नागों के ईश्वर" जो भक्तों की हर विष से रक्षा करते हैं। शिवलिंग भूमिगत गर्भगृह में है और मंदिर परिसर में शिवजी की विशाल बैठी हुई प्रतिमा है। द्वारका आने वाले यात्री प्रायः उसी दिन नागेश्वर और बेट द्वारका के दर्शन करते हैं।',
                    'બાર જ્યોતિર્લિંગમાંના એક તરીકે પૂજાતા, "નાગોના ઈશ્વર" જે ભક્તોનું દરેક ઝેરથી રક્ષણ કરે છે. શિવલિંગ ભૂગર્ભ ગર્ભગૃહમાં છે અને મંદિર પરિસરમાં શિવજીની વિશાળ બેઠેલી પ્રતિમા છે. દ્વારકા આવતા યાત્રીઓ મોટે ભાગે એ જ દિવસે નાગેશ્વર અને બેટ દ્વારકાના દર્શન કરે છે.'
                ),
                'best_time' => $t('Shravan month, Maha Shivratri', 'श्रावण मास, महाशिवरात्रि', 'શ્રાવણ માસ, મહાશિવરાત્રિ'),
            ],
            [
                'type' => 'other',
                'name' => $t('Bet Dwarka', 'बेट द्वारका', 'બેટ દ્વારકા'),
                'location' => $t('Bet Dwarka island, near Okha, Devbhumi Dwarka', 'बेट द्वारका द्वीप, ओखा के पास, देवभूमि द्वारका', 'બેટ દ્વારકા ટાપુ, ઓખા પાસે, દેવભૂમિ દ્વારકા'),
                'deity' => $t('Bhagwan Shri Krishna', 'भगवान श्रीकृष्ण', 'ભગવાન શ્રીકૃષ્ણ'),
                'about' => $t(
                    'An island in the Gulf of Kutch, believed to be the home of Shri Krishna and his family. Tradition says Sudama met his friend Krishna here, so rice (chokha) is offered. It is reached from Okha by the Sudarshan Setu bridge or by boat.',
                    'कच्छ की खाड़ी में एक द्वीप, जिसे श्रीकृष्ण और उनके परिवार का निवास माना जाता है। परंपरा के अनुसार यहीं सुदामा अपने मित्र कृष्ण से मिले थे, इसलिए यहाँ चावल अर्पित किए जाते हैं। ओखा से सुदर्शन सेतु पुल या नाव से यहाँ पहुँचा जाता है।',
                    'કચ્છના અખાતમાં આવેલો ટાપુ, જે શ્રીકૃષ્ણ અને તેમના પરિવારનું નિવાસસ્થાન મનાય છે. પરંપરા મુજબ અહીં સુદામા પોતાના મિત્ર કૃષ્ણને મળ્યા હતા, તેથી અહીં ચોખા ચઢાવાય છે. ઓખાથી સુદર્શન સેતુ પુલ અથવા હોડી દ્વારા અહીં પહોંચાય છે.'
                ),
                'best_time' => $t('Janmashtami; October to March for travel', 'जन्माष्टमी; यात्रा के लिए अक्टूबर से मार्च', 'જન્માષ્ટમી; યાત્રા માટે ઓક્ટોબરથી માર્ચ'),
            ],
            [
                'type' => 'other',
                'name' => $t('Shri Rukmini Devi Temple', 'श्री रुक्मिणी देवी मंदिर', 'શ્રી રુક્મિણી દેવી મંદિર'),
                'location' => $t('Near Dwarka, Devbhumi Dwarka', 'द्वारका के पास, देवभूमि द्वारका', 'દ્વારકા પાસે, દેવભૂમિ દ્વારકા'),
                'deity' => $t('Devi Rukmini', 'देवी रुक्मिणी', 'દેવી રુક્મિણી'),
                'about' => $t(
                    'A beautifully carved old temple of Devi Rukmini, chief queen of Shri Krishna, a short distance outside Dwarka. The story goes that sage Durvasa\'s curse kept Rukmini apart from Krishna, which is why her temple stands away from the Dwarkadhish temple. Offering water here is considered meritorious.',
                    'श्रीकृष्ण की पटरानी देवी रुक्मिणी का सुंदर नक्काशी वाला प्राचीन मंदिर, द्वारका से थोड़ी दूरी पर। कथा है कि ऋषि दुर्वासा के शाप से रुक्मिणी कृष्ण से अलग रहीं, इसलिए उनका मंदिर द्वारकाधीश मंदिर से दूर है। यहाँ जल दान पुण्यकारी माना जाता है।',
                    'શ્રીકૃષ્ણનાં પટરાણી દેવી રુક્મિણીનું સુંદર કોતરણીવાળું પ્રાચીન મંદિર, દ્વારકાથી થોડે દૂર. કથા છે કે ઋષિ દુર્વાસાના શાપથી રુક્મિણી કૃષ્ણથી અલગ રહ્યાં, તેથી તેમનું મંદિર દ્વારકાધીશ મંદિરથી દૂર છે. અહીં જળદાન પુણ્યશાળી મનાય છે.'
                ),
                'best_time' => $t('With a Dwarka yatra, all year', 'द्वारका यात्रा के साथ, पूरे वर्ष', 'દ્વારકા યાત્રા સાથે, આખું વર્ષ'),
            ],
            [
                'type' => 'other',
                'name' => $t('Shri Bhalka Tirth', 'श्री भालका तीर्थ', 'શ્રી ભાલકા તીર્થ'),
                'location' => $t('Near Veraval, Gir Somnath', 'वेरावल के पास, गिर सोमनाथ', 'વેરાવળ પાસે, ગીર સોમનાથ'),
                'deity' => $t('Bhagwan Shri Krishna', 'भगवान श्रीकृष्ण', 'ભગવાન શ્રીકૃષ્ણ'),
                'about' => $t(
                    'The sacred place where Shri Krishna, resting under a peepal tree, was struck in the foot by the arrow of the hunter Jara before leaving his earthly body. The temple shows Krishna reclining, with Jara praying for forgiveness. It is visited together with Somnath and the Triveni Sangam.',
                    'वह पवित्र स्थान जहाँ पीपल के नीचे विश्राम करते श्रीकृष्ण के चरण में जरा नामक शिकारी का बाण लगा और फिर उन्होंने देह त्याग किया। मंदिर में श्रीकृष्ण लेटे हुए हैं और जरा क्षमा माँग रहा है। सोमनाथ और त्रिवेणी संगम के साथ यहाँ दर्शन किए जाते हैं।',
                    'એ પવિત્ર સ્થળ જ્યાં પીપળા નીચે વિશ્રામ કરતા શ્રીકૃષ્ણના ચરણમાં જરા નામના શિકારીનું બાણ વાગ્યું અને પછી તેમણે દેહત્યાગ કર્યો. મંદિરમાં શ્રીકૃષ્ણ સૂતેલા છે અને જરા ક્ષમા માંગે છે. સોમનાથ અને ત્રિવેણી સંગમ સાથે અહીં દર્શન થાય છે.'
                ),
                'best_time' => $t('With a Somnath yatra, all year', 'सोमनाथ यात्रा के साथ, पूरे वर्ष', 'સોમનાથ યાત્રા સાથે, આખું વર્ષ'),
            ],
            [
                'type' => 'shakti_peeth',
                'name' => $t('Shri Ambaji Temple', 'श्री अंबाजी मंदिर', 'શ્રી અંબાજી મંદિર'),
                'location' => $t('Ambaji, Banaskantha', 'अंबाजी, बनासकांठा', 'અંબાજી, બનાસકાંઠા'),
                'deity' => $t('Maa Amba', 'माँ अंबा', 'મા અંબા'),
                'about' => $t(
                    'One of the 51 Shakti Peeths, in the Arasur hills near the Gujarat–Rajasthan border. There is no idol: the sacred Shri Visa Yantra is worshipped, decorated so that it looks like the Mother. Nearby Gabbar hill is believed to be the original seat of Maa Amba.',
                    '51 शक्तिपीठों में से एक, गुजरात–राजस्थान सीमा के पास आरासुर की पहाड़ियों में। यहाँ कोई मूर्ति नहीं है: पवित्र श्री वीसा यंत्र की पूजा होती है, जिसे ऐसे सजाया जाता है कि वह माताजी का स्वरूप लगे। पास का गब्बर पर्वत माँ अंबा का मूल स्थान माना जाता है।',
                    '51 શક્તિપીઠમાંનું એક, ગુજરાત–રાજસ્થાન સરહદ પાસે આરાસુરના ડુંગરોમાં. અહીં કોઈ મૂર્તિ નથી: પવિત્ર શ્રી વીસા યંત્રની પૂજા થાય છે, જેને એવો શણગાર થાય છે કે તે માતાજીનું સ્વરૂપ લાગે. પાસેનો ગબ્બર ડુંગર મા અંબાનું મૂળ સ્થાન મનાય છે.'
                ),
                'best_time' => $t('Navratri, Bhadarvi Purnima fair', 'नवरात्रि, भादरवी पूर्णिमा मेला', 'નવરાત્રિ, ભાદરવી પૂનમનો મેળો'),
            ],
            [
                'type' => 'shakti_peeth',
                'name' => $t('Shri Mahakali Temple, Pavagadh', 'श्री महाकाली मंदिर, पावागढ़', 'શ્રી મહાકાળી મંદિર, પાવાગઢ'),
                'location' => $t('Pavagadh hill, Panchmahal', 'पावागढ़ पर्वत, पंचमहाल', 'પાવાગઢ ડુંગર, પંચમહાલ'),
                'deity' => $t('Maa Mahakali', 'माँ महाकाली', 'મા મહાકાળી'),
                'about' => $t(
                    'The temple of Maa Kalika on top of Pavagadh hill, revered as a Shakti Peeth. The hill is part of the Champaner–Pavagadh UNESCO World Heritage Site. Pilgrims climb the steps or take the ropeway for the last part of the way.',
                    'पावागढ़ पर्वत की चोटी पर माँ कालिका का मंदिर, जो शक्तिपीठ के रूप में पूजित है। यह पर्वत चांपानेर–पावागढ़ यूनेस्को विश्व धरोहर स्थल का भाग है। भक्त सीढ़ियाँ चढ़कर या अंतिम भाग रोपवे से तय करते हैं।',
                    'પાવાગઢ ડુંગરની ટોચે મા કાલિકાનું મંદિર, જે શક્તિપીઠ તરીકે પૂજાય છે. આ ડુંગર ચાંપાનેર–પાવાગઢ યુનેસ્કો વિશ્વ ધરોહર સ્થળનો ભાગ છે. ભક્તો પગથિયાં ચઢીને અથવા છેલ્લો ભાગ રોપ-વેથી જાય છે.'
                ),
                'best_time' => $t('Chaitra and Ashwin Navratri, monsoon greenery', 'चैत्र और आश्विन नवरात्रि, वर्षा ऋतु की हरियाली', 'ચૈત્ર અને આસો નવરાત્રિ, ચોમાસાની હરિયાળી'),
            ],
            [
                'type' => 'other',
                'name' => $t('Shri Bahucharaji Temple', 'श्री बहुचराजी मंदिर', 'શ્રી બહુચરાજી મંદિર'),
                'location' => $t('Becharaji, Mehsana', 'बेचराजी, मेहसाणा', 'બેચરાજી, મહેસાણા'),
                'deity' => $t('Maa Bahuchar', 'माँ बहुचर', 'મા બહુચર'),
                'about' => $t(
                    'An important Shakti shrine of North Gujarat, dedicated to Maa Bahuchar, who rides a rooster. Many families come here for their children\'s first haircut (babri) and to fulfil vows. The Mother is worshipped in the form of a Bala Yantra.',
                    'उत्तर गुजरात का महत्वपूर्ण शक्ति धाम, मुर्गे पर सवार माँ बहुचर को समर्पित। कई परिवार यहाँ बच्चों का मुंडन (बाबरी) कराने और मन्नत पूरी करने आते हैं। माताजी की पूजा बाला यंत्र के रूप में होती है।',
                    'ઉત્તર ગુજરાતનું મહત્વનું શક્તિધામ, કૂકડા પર સવાર મા બહુચરને સમર્પિત. ઘણા પરિવારો અહીં બાળકોની બાબરી ઉતારવા અને માનતા પૂરી કરવા આવે છે. માતાજીની પૂજા બાલા યંત્ર સ્વરૂપે થાય છે.'
                ),
                'best_time' => $t('Chaitra Purnima and Ashwin Purnima fairs, Navratri', 'चैत्र पूर्णिमा और आश्विन पूर्णिमा मेले, नवरात्रि', 'ચૈત્રી પૂનમ અને આસો પૂનમના મેળા, નવરાત્રિ'),
            ],
            [
                'type' => 'other',
                'name' => $t('Shri Chamunda Mata Temple, Chotila', 'श्री चामुंडा माता मंदिर, चोटीला', 'શ્રી ચામુંડા માતાજી મંદિર, ચોટીલા'),
                'location' => $t('Chotila hill, Surendranagar', 'चोटीला पर्वत, सुरेंद्रनगर', 'ચોટીલા ડુંગર, સુરેન્દ્રનગર'),
                'deity' => $t('Maa Chamunda', 'माँ चामुंडा', 'મા ચામુંડા'),
                'about' => $t(
                    'The temple of Maa Chamunda on top of Chotila hill, on the Ahmedabad–Rajkot highway. Devotees climb several hundred steps for darshan, and the view from the top is wide and beautiful. Maa Chamunda is the kuldevi of many Saurashtra families.',
                    'अहमदाबाद–राजकोट राजमार्ग पर चोटीला पर्वत की चोटी पर माँ चामुंडा का मंदिर। दर्शन के लिए भक्त कई सौ सीढ़ियाँ चढ़ते हैं और ऊपर से दृश्य बहुत सुंदर दिखता है। माँ चामुंडा सौराष्ट्र के अनेक परिवारों की कुलदेवी हैं।',
                    'અમદાવાદ–રાજકોટ હાઈવે પર ચોટીલા ડુંગરની ટોચે મા ચામુંડાનું મંદિર. દર્શન માટે ભક્તો સેંકડો પગથિયાં ચઢે છે અને ઉપરથી નજારો ખૂબ સુંદર દેખાય છે. મા ચામુંડા સૌરાષ્ટ્રના અનેક પરિવારોનાં કુળદેવી છે.'
                ),
                'best_time' => $t('Navratri; early morning to avoid the heat', 'नवरात्रि; गर्मी से बचने के लिए सुबह जल्दी', 'નવરાત્રિ; ગરમીથી બચવા વહેલી સવારે'),
            ],
            [
                'type' => 'other',
                'name' => $t('Shri Ashapura Mata, Mata no Madh', 'श्री आशापुरा माता, माता नो मढ़', 'શ્રી આશાપુરા માતાજી, માતાના મઢ'),
                'location' => $t('Mata no Madh, Kutch', 'माता नो मढ़, कच्छ', 'માતાના મઢ, કચ્છ'),
                'deity' => $t('Maa Ashapura', 'माँ आशापुरा', 'મા આશાપુરા'),
                'about' => $t(
                    'The main seat of Maa Ashapura, "the one who fulfils hopes", and kuldevi of the Jadeja rulers of Kutch and of many communities. During Navratri, thousands of devotees walk here on foot (padyatra) from across Gujarat.',
                    'माँ आशापुरा, "आशाएँ पूरी करने वाली", का मुख्य धाम और कच्छ के जाडेजा राजवंश तथा अनेक समाजों की कुलदेवी। नवरात्रि में पूरे गुजरात से हज़ारों भक्त पैदल यात्रा करके यहाँ आते हैं।',
                    'મા આશાપુરા, "આશા પૂરી કરનારાં", નું મુખ્ય ધામ અને કચ્છના જાડેજા રાજવંશ તથા અનેક સમાજનાં કુળદેવી. નવરાત્રિમાં આખા ગુજરાતમાંથી હજારો ભક્તો પગપાળા યાત્રા કરીને અહીં આવે છે.'
                ),
                'best_time' => $t('Ashwin Navratri, winter months', 'आश्विन नवरात्रि, सर्दियों के महीने', 'આસો નવરાત્રિ, શિયાળાના મહિના'),
            ],
            [
                'type' => 'other',
                'name' => $t('Shri Khodiyar Mata Temple, Rajpara', 'श्री खोडियार माता मंदिर, राजपरा', 'શ્રી ખોડિયાર માતાજી મંદિર, રાજપરા'),
                'location' => $t('Rajpara, near Sihor, Bhavnagar', 'राजपरा, सिहोर के पास, भावनगर', 'રાજપરા, સિહોર પાસે, ભાવનગર'),
                'deity' => $t('Maa Khodiyar', 'माँ खोडियार', 'મા ખોડિયાર'),
                'about' => $t(
                    'A much-loved temple of Maa Khodiyar beside a lake near Bhavnagar. Maa Khodiyar, who rides a crocodile (magar), is the kuldevi of many Gujarati families and is believed to answer her devotees quickly.',
                    'भावनगर के पास एक सरोवर के किनारे माँ खोडियार का अत्यंत प्रिय मंदिर। मगर पर सवार माँ खोडियार अनेक गुजराती परिवारों की कुलदेवी हैं और माना जाता है कि वे भक्तों की पुकार जल्दी सुनती हैं।',
                    'ભાવનગર પાસે તળાવ કિનારે મા ખોડિયારનું ખૂબ પ્રિય મંદિર. મગર પર સવાર મા ખોડિયાર અનેક ગુજરાતી પરિવારોનાં કુળદેવી છે અને મનાય છે કે તેઓ ભક્તોની પુકાર જલ્દી સાંભળે છે.'
                ),
                'best_time' => $t('Maha Sud Aatham (Khodiyar Jayanti), Navratri', 'माघ शुक्ल अष्टमी (खोडियार जयंती), नवरात्रि', 'મહા સુદ આઠમ (ખોડિયાર જયંતી), નવરાત્રિ'),
            ],
            [
                'type' => 'other',
                'name' => $t('Shri Umiya Mata Temple, Unjha', 'श्री उमिया माता मंदिर, ऊंझा', 'શ્રી ઉમિયા માતાજી મંદિર, ઊંઝા'),
                'location' => $t('Unjha, Mehsana', 'ऊंझा, मेहसाणा', 'ઊંઝા, મહેસાણા'),
                'deity' => $t('Maa Umiya (Parvati)', 'माँ उमिया (पार्वती)', 'મા ઉમિયા (પાર્વતી)'),
                'about' => $t(
                    'The main temple of Maa Umiya, a form of Devi Parvati, and kuldevi of the Kadva Patidar community. It is a centre of faith and community service, and its large festivals draw devotees from Gujarat and abroad.',
                    'देवी पार्वती के स्वरूप माँ उमिया का मुख्य मंदिर और कड़वा पाटीदार समाज की कुलदेवी। यह आस्था और समाज सेवा का केंद्र है और इसके बड़े उत्सवों में गुजरात और विदेश से भक्त आते हैं।',
                    'દેવી પાર્વતીના સ્વરૂપ મા ઉમિયાનું મુખ્ય મંદિર અને કડવા પાટીદાર સમાજનાં કુળદેવી. આ શ્રદ્ધા અને સમાજસેવાનું કેન્દ્ર છે અને તેના મોટા ઉત્સવોમાં ગુજરાત અને વિદેશથી ભક્તો આવે છે.'
                ),
                'best_time' => $t('Navratri, Maha month festivals', 'नवरात्रि, माघ मास के उत्सव', 'નવરાત્રિ, મહા માસના ઉત્સવો'),
            ],
            [
                'type' => 'other',
                'name' => $t('Shri Kashtabhanjan Dev Hanumanji, Sarangpur', 'श्री कष्टभंजन देव हनुमानजी, सारंगपुर', 'શ્રી કષ્ટભંજન દેવ હનુમાનજી, સાળંગપુર'),
                'location' => $t('Sarangpur (Salangpur), Botad', 'सारंगपुर (सालंगपुर), बोटाद', 'સાળંગપુર, બોટાદ'),
                'deity' => $t('Shri Hanumanji (Kashtabhanjan Dev)', 'श्री हनुमानजी (कष्टभंजन देव)', 'શ્રી હનુમાનજી (કષ્ટભંજન દેવ)'),
                'about' => $t(
                    'The famous Hanumanji temple of the Swaminarayan Sampraday, whose murti was installed by Sadguru Gopalanand Swami. Devotees come from all over to be freed from troubles (kasht), fear and evil influences. A giant statue of Hanumanji now stands in the temple complex.',
                    'स्वामिनारायण संप्रदाय का प्रसिद्ध हनुमानजी मंदिर, जिसकी मूर्ति सद्गुरु गोपालानंद स्वामी ने प्रतिष्ठित की थी। कष्ट, भय और बुरी शक्तियों से मुक्ति के लिए दूर-दूर से भक्त आते हैं। मंदिर परिसर में अब हनुमानजी की विशाल प्रतिमा भी है।',
                    'સ્વામિનારાયણ સંપ્રદાયનું પ્રખ્યાત હનુમાનજી મંદિર, જેની મૂર્તિ સદ્ગુરુ ગોપાળાનંદ સ્વામીએ પ્રતિષ્ઠિત કરી હતી. કષ્ટ, ભય અને નડતરથી મુક્તિ માટે દૂર-દૂરથી ભક્તો આવે છે. મંદિર પરિસરમાં હવે હનુમાનજીની વિશાળ પ્રતિમા પણ છે.'
                ),
                'best_time' => $t('Saturdays and Tuesdays, Hanuman Jayanti, Kali Chaudas', 'शनिवार और मंगलवार, हनुमान जयंती, काली चौदस', 'શનિવાર અને મંગળવાર, હનુમાન જયંતી, કાળી ચૌદસ'),
            ],
            [
                'type' => 'other',
                'name' => $t('Shri Swaminarayan Mandir, Vadtal', 'श्री स्वामिनारायण मंदिर, वडताल', 'શ્રી સ્વામિનારાયણ મંદિર, વડતાલ'),
                'location' => $t('Vadtal, Kheda', 'वडताल, खेड़ा', 'વડતાલ, ખેડા'),
                'deity' => $t('Shri Laxminarayan Dev', 'श्री लक्ष्मीनारायण देव', 'શ્રી લક્ષ્મીનારાયણ દેવ'),
                'about' => $t(
                    'A great temple built by Bhagwan Swaminarayan himself, where he installed Shri Laxminarayan Dev in 1824. It is the seat of the Laxminarayan Dev Gadi, and the Shikshapatri was written here. Its lotus-shaped design and colourful paintings are special.',
                    'स्वयं भगवान स्वामिनारायण द्वारा बनवाया गया महान मंदिर, जहाँ उन्होंने 1824 में श्री लक्ष्मीनारायण देव की प्रतिष्ठा की। यह लक्ष्मीनारायण देव गादी का मुख्यालय है और शिक्षापत्री यहीं लिखी गई थी। इसकी कमल जैसी रचना और रंगीन चित्रकारी विशेष है।',
                    'સ્વયં ભગવાન સ્વામિનારાયણે બંધાવેલું મહાન મંદિર, જ્યાં તેમણે 1824માં શ્રી લક્ષ્મીનારાયણ દેવની પ્રતિષ્ઠા કરી. આ લક્ષ્મીનારાયણ દેવ ગાદીનું મુખ્ય સ્થાન છે અને શિક્ષાપત્રી અહીં લખાઈ હતી. તેની કમળ જેવી રચના અને રંગીન ચિત્રકામ વિશેષ છે.'
                ),
                'best_time' => $t('Kartik Purnima, Vasant Panchami, Swaminarayan Jayanti', 'कार्तिक पूर्णिमा, वसंत पंचमी, स्वामिनारायण जयंती', 'કાર્તિકી પૂનમ, વસંત પંચમી, સ્વામિનારાયણ જયંતી'),
            ],
            [
                'type' => 'other',
                'name' => $t('Shri Gopinathji Dev Mandir, Gadhada', 'श्री गोपीनाथजी देव मंदिर, गढड़ा', 'શ્રી ગોપીનાથજી દેવ મંદિર, ગઢડા'),
                'location' => $t('Gadhada, Botad', 'गढड़ा, बोटाद', 'ગઢડા, બોટાદ'),
                'deity' => $t('Shri Gopinathji Dev', 'श्री गोपीनाथजी देव', 'શ્રી ગોપીનાથજી દેવ'),
                'about' => $t(
                    'Gadhada, on the bank of the Ghela river, is where Bhagwan Swaminarayan lived for many years at the darbar of his devotee Dada Khachar. Most of the Vachanamrut discourses were given here, and he himself built this temple of Shri Gopinathji.',
                    'घेला नदी के किनारे गढड़ा वह स्थान है जहाँ भगवान स्वामिनारायण अपने भक्त दादा खाचर के दरबार में कई वर्ष रहे। वचनामृत के अधिकांश प्रवचन यहीं हुए और उन्होंने स्वयं श्री गोपीनाथजी का यह मंदिर बनवाया।',
                    'ઘેલા નદીના કિનારે ગઢડા એ સ્થળ છે જ્યાં ભગવાન સ્વામિનારાયણ પોતાના ભક્ત દાદા ખાચરના દરબારમાં ઘણાં વર્ષ રહ્યા. વચનામૃતનાં મોટા ભાગનાં પ્રવચનો અહીં થયાં અને તેમણે પોતે શ્રી ગોપીનાથજીનું આ મંદિર બંધાવ્યું.'
                ),
                'best_time' => $t('Swaminarayan Jayanti, Annakut after Diwali', 'स्वामिनारायण जयंती, दिवाली के बाद अन्नकूट', 'સ્વામિનારાયણ જયંતી, દિવાળી પછી અન્નકૂટ'),
            ],
            [
                'type' => 'other',
                'name' => $t('Shri Swaminarayan Mandir, Kalupur', 'श्री स्वामिनारायण मंदिर, कालूपुर', 'શ્રી સ્વામિનારાયણ મંદિર, કાલુપુર'),
                'location' => $t('Kalupur, Ahmedabad', 'कालूपुर, अहमदाबाद', 'કાલુપુર, અમદાવાદ'),
                'deity' => $t('Shri NarNarayan Dev', 'श्री नरनारायण देव', 'શ્રી નરનારાયણ દેવ'),
                'about' => $t(
                    'The first temple of the Swaminarayan Sampraday, built on land given by the British government and opened in 1822 by Bhagwan Swaminarayan. It is the seat of the NarNarayan Dev Gadi and is famous for its rich wood carving in the old city of Ahmedabad.',
                    'स्वामिनारायण संप्रदाय का पहला मंदिर, ब्रिटिश सरकार द्वारा दी गई भूमि पर बना और 1822 में भगवान स्वामिनारायण द्वारा प्रतिष्ठित। यह नरनारायण देव गादी का मुख्यालय है और पुराने अहमदाबाद में अपनी सुंदर लकड़ी की नक्काशी के लिए प्रसिद्ध है।',
                    'સ્વામિનારાયણ સંપ્રદાયનું પ્રથમ મંદિર, બ્રિટિશ સરકારે આપેલી જમીન પર બંધાયેલું અને 1822માં ભગવાન સ્વામિનારાયણે પ્રતિષ્ઠિત કરેલું. આ નરનારાયણ દેવ ગાદીનું મુખ્ય સ્થાન છે અને જૂના અમદાવાદમાં તેની સુંદર કાષ્ઠ કોતરણી માટે પ્રખ્યાત છે.'
                ),
                'best_time' => $t('Diwali and Annakut, Swaminarayan Jayanti', 'दिवाली और अन्नकूट, स्वामिनारायण जयंती', 'દિવાળી અને અન્નકૂટ, સ્વામિનારાયણ જયંતી'),
            ],
            [
                'type' => 'other',
                'name' => $t('Swaminarayan Akshardham, Gandhinagar', 'स्वामिनारायण अक्षरधाम, गांधीनगर', 'સ્વામિનારાયણ અક્ષરધામ, ગાંધીનગર'),
                'location' => $t('Sector 20, Gandhinagar', 'सेक्टर 20, गांधीनगर', 'સેક્ટર 20, ગાંધીનગર'),
                'deity' => $t('Bhagwan Swaminarayan', 'भगवान स्वामिनारायण', 'ભગવાન સ્વામિનારાયણ'),
                'about' => $t(
                    'A grand temple of pink sandstone built by BAPS and opened in 1992, with a gold-leafed murti of Bhagwan Swaminarayan. Along with darshan, it has exhibitions on Indian culture and values, gardens and an evening water show.',
                    'BAPS द्वारा बनाया गया गुलाबी बलुआ पत्थर का भव्य मंदिर, 1992 में खुला, जिसमें भगवान स्वामिनारायण की स्वर्ण-मंडित मूर्ति है। दर्शन के साथ यहाँ भारतीय संस्कृति और मूल्यों की प्रदर्शनियाँ, उद्यान और संध्या का जल शो है।',
                    'BAPS દ્વારા બંધાયેલું ગુલાબી રેતિયા પથ્થરનું ભવ્ય મંદિર, 1992માં ખુલ્યું, જેમાં ભગવાન સ્વામિનારાયણની સુવર્ણમંડિત મૂર્તિ છે. દર્શન સાથે અહીં ભારતીય સંસ્કૃતિ અને મૂલ્યોનાં પ્રદર્શનો, બગીચા અને સાંજનો વોટર શો છે.'
                ),
                'best_time' => $t('Evenings; Diwali festival lights', 'शाम का समय; दिवाली की रोशनी', 'સાંજનો સમય; દિવાળીની રોશની'),
            ],
            [
                'type' => 'other',
                'name' => $t('Shri Ranchhodraiji Temple, Dakor', 'श्री रणछोड़रायजी मंदिर, डाकोर', 'શ્રી રણછોડરાયજી મંદિર, ડાકોર'),
                'location' => $t('Dakor, Kheda', 'डाकोर, खेड़ा', 'ડાકોર, ખેડા'),
                'deity' => $t('Bhagwan Shri Krishna (Ranchhodraiji)', 'भगवान श्रीकृष्ण (रणछोड़रायजी)', 'ભગવાન શ્રીકૃષ્ણ (રણછોડરાયજી)'),
                'about' => $t(
                    'A famous Krishna temple where the Lord is worshipped as Ranchhodraiji. Tradition says the murti came from Dwarka with the great devotee Bodana, pleased by his devotion. On Phagun Purnima, lakhs of devotees walk to Dakor on foot.',
                    'प्रसिद्ध कृष्ण मंदिर जहाँ भगवान की पूजा रणछोड़रायजी के रूप में होती है। परंपरा के अनुसार परम भक्त बोडाणा की भक्ति से प्रसन्न होकर मूर्ति द्वारका से उनके साथ आई। फागुन पूर्णिमा पर लाखों भक्त पैदल डाकोर आते हैं।',
                    'પ્રખ્યાત કૃષ્ણ મંદિર જ્યાં ભગવાનની પૂજા રણછોડરાયજી તરીકે થાય છે. પરંપરા મુજબ પરમ ભક્ત બોડાણાની ભક્તિથી પ્રસન્ન થઈ મૂર્તિ દ્વારકાથી તેમની સાથે આવી. ફાગણી પૂનમે લાખો ભક્તો પગપાળા ડાકોર આવે છે.'
                ),
                'best_time' => $t('Phagun Purnima (Holi), Sharad Purnima, Janmashtami', 'फागुन पूर्णिमा (होली), शरद पूर्णिमा, जन्माष्टमी', 'ફાગણી પૂનમ (હોળી), શરદ પૂનમ, જન્માષ્ટમી'),
            ],
            [
                'type' => 'other',
                'name' => $t('Shri Shamlaji Temple', 'श्री शामलाजी मंदिर', 'શ્રી શામળાજી મંદિર'),
                'location' => $t('Shamlaji, Aravalli', 'शामलाजी, अरवल्ली', 'શામળાજી, અરવલ્લી'),
                'deity' => $t('Bhagwan Vishnu (Shamlaji / Gadadhar)', 'भगवान विष्णु (शामलाजी / गदाधर)', 'ભગવાન વિષ્ણુ (શામળાજી / ગદાધર)'),
                'about' => $t(
                    'An ancient temple of Bhagwan Vishnu in his dark form, Shamlaji, on the bank of the Meshvo river in the Aravalli hills. The old stone temple is richly carved. It is also an important place of faith for the tribal communities of the area.',
                    'अरावली की पहाड़ियों में मेश्वो नदी के किनारे भगवान विष्णु के श्याम स्वरूप शामलाजी का प्राचीन मंदिर। पुराने पत्थर के मंदिर पर सुंदर नक्काशी है। यह क्षेत्र के आदिवासी समाज के लिए भी आस्था का महत्वपूर्ण स्थान है।',
                    'અરવલ્લીના ડુંગરોમાં મેશ્વો નદીના કિનારે ભગવાન વિષ્ણુના શ્યામ સ્વરૂપ શામળાજીનું પ્રાચીન મંદિર. જૂના પથ્થરના મંદિર પર સુંદર કોતરણી છે. આ વિસ્તારના આદિવાસી સમાજ માટે પણ આ શ્રદ્ધાનું મહત્વનું સ્થાન છે.'
                ),
                'best_time' => $t('Kartik Purnima fair, Janmashtami', 'कार्तिक पूर्णिमा मेला, जन्माष्टमी', 'કાર્તિકી પૂનમનો મેળો, જન્માષ્ટમી'),
            ],
            [
                'type' => 'other',
                'name' => $t('Girnar (Amba Mata & Guru Dattatreya)', 'गिरनार (अंबा माता और गुरु दत्तात्रेय)', 'ગિરનાર (અંબાજી અને ગુરુ દત્તાત્રેય)'),
                'location' => $t('Girnar mountain, Junagadh', 'गिरनार पर्वत, जूनागढ़', 'ગિરનાર પર્વત, જૂનાગઢ'),
                'deity' => $t('Maa Amba, Guru Dattatreya', 'माँ अंबा, गुरु दत्तात्रेय', 'મા અંબા, ગુરુ દત્તાત્રેય'),
                'about' => $t(
                    'The holy mountain of Junagadh, with temples of Amba Mata and Guru Dattatreya on its peaks and ancient Jain temples on the way. The full climb is about ten thousand steps; a ropeway now goes up to the Amba Mata temple. The Lili Parikrama around Girnar in Kartik is a great event.',
                    'जूनागढ़ का पवित्र पर्वत, जिसकी चोटियों पर अंबा माता और गुरु दत्तात्रेय के मंदिर हैं और रास्ते में प्राचीन जैन मंदिर हैं। पूरी चढ़ाई लगभग दस हज़ार सीढ़ियों की है; अब अंबा माता मंदिर तक रोपवे भी है। कार्तिक में गिरनार की लीली परिक्रमा बड़ा आयोजन है।',
                    'જૂનાગઢનો પવિત્ર પર્વત, જેનાં શિખરો પર અંબાજી અને ગુરુ દત્તાત્રેયનાં મંદિરો છે અને રસ્તામાં પ્રાચીન જૈન દેરાસરો છે. આખી ચઢાઈ આશરે દસ હજાર પગથિયાંની છે; હવે અંબાજી મંદિર સુધી રોપ-વે પણ છે. કારતકમાં ગિરનારની લીલી પરિક્રમા મોટો ઉત્સવ છે.'
                ),
                'best_time' => $t('Lili Parikrama (Kartik), winter months', 'लीली परिक्रमा (कार्तिक), सर्दियों के महीने', 'લીલી પરિક્રમા (કારતક), શિયાળાના મહિના'),
            ],
            [
                'type' => 'other',
                'name' => $t('Shri Bhavnath Mahadev', 'श्री भवनाथ महादेव', 'શ્રી ભવનાથ મહાદેવ'),
                'location' => $t('Foot of Girnar, Junagadh', 'गिरनार की तलहटी, जूनागढ़', 'ગિરનારની તળેટી, જૂનાગઢ'),
                'deity' => $t('Bhagwan Shiva', 'भगवान शिव', 'ભગવાન શિવ'),
                'about' => $t(
                    'An ancient Shiva temple at the foot of Girnar, beside the Mrugi Kund. Its Maha Shivratri fair is one of the biggest in Gujarat, when sadhus and Naga bavas gather from all over India.',
                    'गिरनार की तलहटी में मृगी कुंड के पास प्राचीन शिव मंदिर। इसका महाशिवरात्रि मेला गुजरात के सबसे बड़े मेलों में से है, जब पूरे भारत से साधु और नागा बाबा यहाँ आते हैं।',
                    'ગિરનારની તળેટીમાં મૃગીકુંડ પાસે પ્રાચીન શિવ મંદિર. તેનો મહાશિવરાત્રિનો મેળો ગુજરાતના સૌથી મોટા મેળાઓમાંનો એક છે, જ્યારે આખા ભારતમાંથી સાધુ-સંતો અને નાગા બાવાઓ અહીં આવે છે.'
                ),
                'best_time' => $t('Maha Shivratri fair, Shravan month', 'महाशिवरात्रि मेला, श्रावण मास', 'મહાશિવરાત્રિનો મેળો, શ્રાવણ માસ'),
            ],
            [
                'type' => 'other',
                'name' => $t('Shri Jalaram Bapa Temple, Virpur', 'श्री जलाराम बापा मंदिर, वीरपुर', 'શ્રી જલારામ બાપા મંદિર, વીરપુર'),
                'location' => $t('Virpur, Rajkot', 'वीरपुर, राजकोट', 'વીરપુર, રાજકોટ'),
                'deity' => $t('Sant Shri Jalaram Bapa', 'संत श्री जलाराम बापा', 'સંત શ્રી જલારામ બાપા'),
                'about' => $t(
                    'The home of the saint Jalaram Bapa, devotee of Shri Ram, who fed everyone who came to his door. His sadavrat (free food) still continues, and the temple is known for accepting no donations. "Jya tukdo, tya Hari dukdo" — where food is shared, God is near.',
                    'श्रीराम के भक्त संत जलाराम बापा का धाम, जिन्होंने अपने द्वार आए हर व्यक्ति को भोजन कराया। उनका सदाव्रत (निःशुल्क भोजन) आज भी चलता है और यह मंदिर कोई दान न लेने के लिए जाना जाता है। "ज्यां टुकड़ो, त्यां हरि ढूंकड़ो" — जहाँ अन्न बाँटा जाता है, वहाँ प्रभु पास हैं।',
                    'શ્રીરામના ભક્ત સંત જલારામ બાપાનું ધામ, જેમણે પોતાના દ્વારે આવેલા દરેકને જમાડ્યા. તેમનું સદાવ્રત આજે પણ ચાલે છે અને આ મંદિર કોઈ દાન ન લેવા માટે જાણીતું છે. "જ્યાં ટુકડો, ત્યાં હરિ ઢૂંકડો."'
                ),
                'best_time' => $t('Jalaram Jayanti (Kartik Sud Satam)', 'जलाराम जयंती (कार्तिक शुक्ल सप्तमी)', 'જલારામ જયંતી (કારતક સુદ સાતમ)'),
            ],
            [
                'type' => 'other',
                'name' => $t('Satadhar Dham (Apa Giga)', 'सतधार धाम (आपा गीगा)', 'સતાધાર ધામ (આપા ગીગા)'),
                'location' => $t('Satadhar, near Visavadar, Junagadh', 'सतधार, विसावदर के पास, जूनागढ़', 'સતાધાર, વિસાવદર પાસે, જૂનાગઢ'),
                'deity' => $t('Sant Apa Giga, Bhagwan Shiva', 'संत आपा गीगा, भगवान शिव', 'સંત આપા ગીગા, ભગવાન શિવ'),
                'about' => $t(
                    'A sacred place of Saurashtra founded by the saint Apa Giga, on the bank of the Aambajal river. It is known for its annakshetra, where every visitor is served food, and for the service of cows and the poor.',
                    'आंबाजल नदी के किनारे संत आपा गीगा द्वारा स्थापित सौराष्ट्र का पवित्र धाम। यह अपने अन्नक्षेत्र के लिए प्रसिद्ध है जहाँ हर आगंतुक को भोजन मिलता है, और गौ तथा गरीबों की सेवा के लिए।',
                    'આંબાજળ નદીના કિનારે સંત આપા ગીગાએ સ્થાપેલું સૌરાષ્ટ્રનું પવિત્ર ધામ. તે તેના અન્નક્ષેત્ર માટે જાણીતું છે જ્યાં દરેક આવનારને ભોજન મળે છે, અને ગૌ તથા ગરીબોની સેવા માટે.'
                ),
                'best_time' => $t('Guru Purnima, all year', 'गुरु पूर्णिमा, पूरे वर्ष', 'ગુરુ પૂર્ણિમા, આખું વર્ષ'),
            ],
            [
                'type' => 'other',
                'name' => $t('Bajrangdas Bapa Ashram, Bagdana', 'बजरंगदास बापा आश्रम, बगदाणा', 'બજરંગદાસ બાપા આશ્રમ, બગદાણા'),
                'location' => $t('Bagdana, Bhavnagar', 'बगदाणा, भावनगर', 'બગદાણા, ભાવનગર'),
                'deity' => $t('Sant Shri Bajrangdas Bapa', 'संत श्री बजरंगदास बापा', 'સંત શ્રી બજરંગદાસ બાપા'),
                'about' => $t(
                    'The ashram of the much-loved saint Bajrangdas Bapa ("Bapa Sitaram"), on the bank of the Bagad river. Food is served to all visitors, day and night, and the ashram is known for service to the needy.',
                    'बगड़ नदी के किनारे अत्यंत प्रिय संत बजरंगदास बापा ("बापा सीताराम") का आश्रम। यहाँ दिन-रात हर आगंतुक को भोजन कराया जाता है और आश्रम ज़रूरतमंदों की सेवा के लिए जाना जाता है।',
                    'બગડ નદીના કિનારે ખૂબ પ્રિય સંત બજરંગદાસ બાપા ("બાપા સીતારામ")નો આશ્રમ. અહીં દિવસ-રાત દરેક આવનારને ભોજન કરાવાય છે અને આશ્રમ જરૂરિયાતમંદોની સેવા માટે જાણીતો છે.'
                ),
                'best_time' => $t('Guru Purnima, Bapa\'s Punyatithi', 'गुरु पूर्णिमा, बापा की पुण्यतिथि', 'ગુરુ પૂર્ણિમા, બાપાની પુણ્યતિથિ'),
            ],
            [
                'type' => 'other',
                'name' => $t('Shri Nishkalank Mahadev, Koliyak', 'श्री निष्कलंक महादेव, कोलियाक', 'શ્રી નિષ્કલંક મહાદેવ, કોળિયાક'),
                'location' => $t('Koliyak beach, Bhavnagar', 'कोलियाक समुद्र तट, भावनगर', 'કોળિયાક દરિયાકિનારો, ભાવનગર'),
                'deity' => $t('Bhagwan Shiva (five Shivlings)', 'भगवान शिव (पाँच शिवलिंग)', 'ભગવાન શિવ (પાંચ શિવલિંગ)'),
                'about' => $t(
                    'A unique temple inside the sea: five Shivlings, believed to have been installed by the Pandavas to be freed from sin, stand on a rock out in the sea. At high tide they go under water; darshan is possible only when the tide goes out, walking through the sea.',
                    'समुद्र के अंदर एक अनोखा मंदिर: पाँच शिवलिंग, जिन्हें पांडवों ने पाप से मुक्ति के लिए स्थापित किया माना जाता है, समुद्र में एक चट्टान पर हैं। ज्वार के समय वे पानी में डूब जाते हैं; भाटा आने पर ही समुद्र में चलकर दर्शन होते हैं।',
                    'દરિયાની અંદર એક અનોખું મંદિર: પાંચ શિવલિંગ, જે પાંડવોએ પાપમાંથી મુક્તિ માટે સ્થાપ્યાં હોવાનું મનાય છે, દરિયામાં એક ખડક પર છે. ભરતી વખતે તે પાણીમાં ડૂબી જાય છે; ઓટ આવે ત્યારે જ દરિયામાં ચાલીને દર્શન થાય છે.'
                ),
                'best_time' => $t('Bhadarvi Amas fair; check the tide time before going', 'भादरवी अमावस्या मेला; जाने से पहले ज्वार-भाटे का समय देखें', 'ભાદરવી અમાસનો મેળો; જતાં પહેલાં ભરતી-ઓટનો સમય જોવો'),
            ],
            [
                'type' => 'other',
                'name' => $t('Shri Stambheshwar Mahadev, Kavi Kamboi', 'श्री स्तंभेश्वर महादेव, कावी कंबोई', 'શ્રી સ્તંભેશ્વર મહાદેવ, કાવી કંબોઈ'),
                'location' => $t('Kavi Kamboi, Bharuch', 'कावी कंबोई, भरूच', 'કાવી કંબોઈ, ભરૂચ'),
                'deity' => $t('Bhagwan Shiva', 'भगवान शिव', 'ભગવાન શિવ'),
                'about' => $t(
                    'The "disappearing temple" on the coast of the Gulf of Khambhat: at high tide the sea covers the Shivling, and it appears again when the water goes back. Tradition links it to Kartikeya after his victory over the demon Tarakasur.',
                    'खंभात की खाड़ी के किनारे "गायब होने वाला मंदिर": ज्वार के समय समुद्र शिवलिंग को ढक लेता है और पानी उतरने पर वह फिर दिखाई देता है। परंपरा इसे तारकासुर पर विजय के बाद कार्तिकेय से जोड़ती है।',
                    'ખંભાતના અખાતના કિનારે "અદૃશ્ય થતું મંદિર": ભરતી વખતે દરિયો શિવલિંગને ઢાંકી દે છે અને પાણી ઊતરે ત્યારે તે ફરી દેખાય છે. પરંપરા તેને તારકાસુર પર વિજય પછી કાર્તિકેય સાથે જોડે છે.'
                ),
                'best_time' => $t('Shravan month, Maha Shivratri; check tide timings', 'श्रावण मास, महाशिवरात्रि; ज्वार का समय देखें', 'શ્રાવણ માસ, મહાશિવરાત્રિ; ભરતીનો સમય જોવો'),
            ],
            [
                'type' => 'other',
                'name' => $t('Sun Temple, Modhera', 'सूर्य मंदिर, मोढेरा', 'સૂર્ય મંદિર, મોઢેરા'),
                'location' => $t('Modhera, Mehsana', 'मोढेरा, मेहसाणा', 'મોઢેરા, મહેસાણા'),
                'deity' => $t('Surya Dev', 'सूर्य देव', 'સૂર્ય દેવ'),
                'about' => $t(
                    'A masterpiece of Solanki-era architecture, built in 1026–27 under King Bhima I and dedicated to Surya Dev. The stepped Surya Kund in front and the finely carved pillars are famous. Worship is no longer performed here; it is a protected monument.',
                    'सोलंकी काल की स्थापत्य कला का उत्कृष्ट नमूना, राजा भीमदेव प्रथम के समय 1026–27 में बना और सूर्य देव को समर्पित। सामने का सीढ़ीदार सूर्य कुंड और बारीक नक्काशी वाले स्तंभ प्रसिद्ध हैं। यहाँ अब पूजा नहीं होती; यह संरक्षित स्मारक है।',
                    'સોલંકી કાળના સ્થાપત્યનો ઉત્કૃષ્ટ નમૂનો, રાજા ભીમદેવ પહેલાના સમયમાં 1026–27માં બંધાયેલું અને સૂર્ય દેવને સમર્પિત. સામેનો પગથિયાંવાળો સૂર્ય કુંડ અને બારીક કોતરણીવાળા સ્તંભો પ્રખ્યાત છે. અહીં હવે પૂજા થતી નથી; આ સંરક્ષિત સ્મારક છે.'
                ),
                'best_time' => $t('Modhera Dance Festival (January), winter mornings', 'मोढेरा नृत्य महोत्सव (जनवरी), सर्दियों की सुबह', 'મોઢેરા નૃત્ય મહોત્સવ (જાન્યુઆરી), શિયાળાની સવાર'),
            ],
            [
                'type' => 'other',
                'name' => $t('Shri Bhadrakali Mata Temple', 'श्री भद्रकाली माता मंदिर', 'શ્રી ભદ્રકાળી માતાજી મંદિર'),
                'location' => $t('Bhadra Fort, Ahmedabad', 'भद्र किला, अहमदाबाद', 'ભદ્રનો કિલ્લો, અમદાવાદ'),
                'deity' => $t('Maa Bhadrakali', 'माँ भद्रकाली', 'મા ભદ્રકાળી'),
                'about' => $t(
                    'The temple of Maa Bhadrakali, the protecting goddess (nagar devi) of Ahmedabad, at the old Bhadra Fort in the heart of the city. Many Ahmedabad families begin auspicious work with her darshan.',
                    'अहमदाबाद की रक्षक देवी (नगर देवी) माँ भद्रकाली का मंदिर, शहर के बीच पुराने भद्र किले में। अहमदाबाद के कई परिवार शुभ कार्य की शुरुआत उनके दर्शन से करते हैं।',
                    'અમદાવાદનાં રક્ષક દેવી (નગરદેવી) મા ભદ્રકાળીનું મંદિર, શહેરની વચ્ચે જૂના ભદ્રના કિલ્લામાં. અમદાવાદના ઘણા પરિવારો શુભ કાર્યની શરૂઆત તેમના દર્શનથી કરે છે.'
                ),
                'best_time' => $t('Navratri, new year (Bestu Varas)', 'नवरात्रि, नववर्ष (बेसतुं वर्ष)', 'નવરાત્રિ, બેસતું વર્ષ'),
            ],
            [
                'type' => 'other',
                'name' => $t('Narayan Sarovar & Koteshwar Mahadev', 'नारायण सरोवर और कोटेश्वर महादेव', 'નારાયણ સરોવર અને કોટેશ્વર મહાદેવ'),
                'location' => $t('Lakhpat taluka, Kutch', 'लखपत तालुका, कच्छ', 'લખપત તાલુકો, કચ્છ'),
                'deity' => $t('Bhagwan Vishnu (Narayan), Bhagwan Shiva', 'भगवान विष्णु (नारायण), भगवान शिव', 'ભગવાન વિષ્ણુ (નારાયણ), ભગવાન શિવ'),
                'about' => $t(
                    'Narayan Sarovar is one of the five sacred lakes (Pancha Sarovar) of India, at the far western edge of Kutch. Close by, Koteshwar Mahadev stands at the meeting of land and sea; tradition links its Shivling to a story of Ravana.',
                    'नारायण सरोवर भारत के पाँच पवित्र सरोवरों (पंच सरोवर) में से एक है, कच्छ के सुदूर पश्चिमी छोर पर। पास ही धरती और समुद्र के मिलन पर कोटेश्वर महादेव हैं; परंपरा उनके शिवलिंग को रावण की एक कथा से जोड़ती है।',
                    'નારાયણ સરોવર ભારતનાં પાંચ પવિત્ર સરોવરો (પંચ સરોવર)માંનું એક છે, કચ્છના છેક પશ્ચિમ છેડે. પાસે જ ધરતી અને દરિયાના મિલન સ્થળે કોટેશ્વર મહાદેવ છે; પરંપરા તેમના શિવલિંગને રાવણની એક કથા સાથે જોડે છે.'
                ),
                'best_time' => $t('Kartik Purnima fair, winter months', 'कार्तिक पूर्णिमा मेला, सर्दियों के महीने', 'કાર્તિકી પૂનમનો મેળો, શિયાળાના મહિના'),
            ],
        ];
    }

    public function up(): void
    {
        foreach ($this->temples() as $i => $t) {
            $exists = Temple::query()->get(['id', 'name'])
                ->contains(fn (Temple $x) => ($x->name['en'] ?? null) === $t['name']['en']);
            if ($exists) {
                continue;
            }
            Temple::create($t + ['state' => 'Gujarat', 'sort_order' => $i + 1, 'is_active' => true]);
        }
    }

    public function down(): void
    {
        $names = array_map(fn ($t) => $t['name']['en'], $this->temples());
        Temple::query()->get(['id', 'name'])
            ->filter(fn (Temple $x) => in_array($x->name['en'] ?? null, $names, true))
            ->each->delete();
    }
};
