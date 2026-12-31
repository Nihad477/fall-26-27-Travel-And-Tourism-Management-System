<?php
/* views/auth/signup.php  -  Create account (Member 4)
   From signUp(): $form (what the user typed), $errors (field id => message) */
require __DIR__ . "/../partials/header.php";

// One field's error from PHP, ready to print
function signupError(array $errors, string $field): string
{
    return htmlspecialchars($errors[$field] ?? "");
}

// " checked" when a ticked checkbox list ("Nature, Beach") has this value
function isTicked(string $list, string $value): string
{
    return in_array($value, explode(", ", $list), true) ? " checked" : "";
}

// The side photo follows the chosen role (js/signup.js changes it too)
$photos = [
    "Guide"    => ["images/side-guide.jpg", "Tour guide showing a map to a group"],
    "Provider" => ["images/side-provider.jpg", "Hotel room with a big bed and a city view"],
];
$photo = $photos[$form["role"]] ?? ["images/side-traveller.jpg", "Traveller with a backpack at the beach"];
$roleCards = ["Traveller" => ["Traveller", "Book tours"], "Guide" => ["Tour Guide", "Lead tours"], "Provider" => ["Service Provider", "Hotel or transport"]];
?>
    <div class="auth-page">
        <aside class="auth-side">
            <img src="<?= $photo[0] ?>" alt="<?= $photo[1] ?>" class="side-photo" id="sidePhoto">
            <a href="index.php" class="logo">TRAVE<span>STRO</span></a>
        </aside>

        <main class="auth-main">
            <div class="auth-box">
                <h1>Create account</h1>
                <p class="muted">Travellers can start right away. Tour guides and service providers need admin approval
                    first. Admin accounts cannot be created here.</p>

                <?php if (count($errors) > 0): ?>
                    <div id="signupNotice" class="notice bad">Some fields need your attention.</div>
                <?php else: ?>
                    <div id="signupNotice" class="notice hidden"></div>
                <?php endif; ?>

                <form id="signupForm" method="post" action="index.php?page=signup" novalidate onsubmit="return validateSignup()">
                    <input type="hidden" name="csrf" value="<?= csrfToken() ?>">

                    <p class="field"><span class="label">I want to join as</span></p>
                    <div class="role-picker" id="rolePicker">
                        <?php foreach ($roleCards as $value => $card): ?>
                            <label class="role-option<?php if ($form["role"] === $value) echo " picked"; ?>">
                                <input type="radio" name="role" value="<?= $value ?>"<?php if ($form["role"] === $value) echo " checked"; ?>>
                                <strong><?= $card[0] ?></strong><br><?= $card[1] ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <small class="field-error" id="rolePickerError"><?= signupError($errors, "rolePicker") ?></small>

                    <fieldset>
                        <legend>About you</legend>
                        <div class="field">
                            <label for="fullName">Full name</label>
                            <input type="text" id="fullName" name="full_name" maxlength="60" placeholder="e.g. Tarannum Afrin Afia" value="<?= htmlspecialchars($form["full_name"]) ?>">
                            <small class="field-error" id="fullNameError"><?= signupError($errors, "fullName") ?></small>
                        </div>
                        <div class="two-col">
                            <div class="field">
                                <label for="userName">Username</label>
                                <input type="text" id="userName" name="username" maxlength="15" placeholder="letters, numbers, _" value="<?= htmlspecialchars($form["username"]) ?>">
                                <small class="muted" id="userNameCheck"></small>
                                <small class="field-error" id="userNameError"><?= signupError($errors, "userName") ?></small>
                            </div>
                            <div class="field">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" maxlength="100" placeholder="you@mail.com" value="<?= htmlspecialchars($form["email"]) ?>">
                                <small class="field-error" id="emailError"><?= signupError($errors, "email") ?></small>
                            </div>
                            <div class="field">
                                <label for="phone">Mobile number</label>
                                <input type="tel" id="phone" name="phone" maxlength="11" placeholder="01XXXXXXXXX" value="<?= htmlspecialchars($form["phone"]) ?>">
                                <small class="field-error" id="phoneError"><?= signupError($errors, "phone") ?></small>
                            </div>
                            <div class="field">
                                <label for="birthDate">Date of birth</label>
                                <input type="date" id="birthDate" name="birth_date" value="<?= htmlspecialchars($form["birth_date"]) ?>">
                                <small class="field-error" id="birthDateError"><?= signupError($errors, "birthDate") ?></small>
                            </div>
                            <div class="field">
                                <label for="password">Password</label>
                                <!-- Passwords are never sent back to the page, not even after an error -->
                                <input type="password" id="password" name="password" maxlength="72" placeholder="8+ characters">
                                <div class="strength">
                                    <div class="strength-fill" id="strengthFill"></div>
                                </div>
                                <small class="muted" id="strengthText">Use letters, numbers and a symbol</small>
                                <small class="field-error" id="passwordError"><?= signupError($errors, "password") ?></small>
                            </div>
                            <div class="field">
                                <label for="confirmPass">Confirm password</label>
                                <input type="password" id="confirmPass" name="confirm" maxlength="72" placeholder="Type it again">
                                <small class="field-error" id="confirmPassError"><?= signupError($errors, "confirmPass") ?></small>
                            </div>
                        </div>
                    </fieldset>

                    <fieldset id="travelerPart" class="<?= $form["role"] === "Traveller" ? "" : "hidden" ?>">
                        <legend>Traveller details</legend>
                        <div class="field">
                            <label for="homeCity">Home city</label>
                            <select id="homeCity" name="home_city">
                                <option value="">Choose a city</option>
                                <?php foreach (CITIES as $city): ?>
                                    <option<?php if ($form["home_city"] === $city) echo " selected"; ?>><?= $city ?></option>
                                <?php endforeach; ?>
                            </select>
                            <small class="field-error" id="homeCityError"><?= signupError($errors, "homeCity") ?></small>
                        </div>
                        <div class="field" id="tripTypes">
                            <span class="label">Trips I like (pick at least one)</span>
                            <?php foreach (TRIP_TYPES as $type): ?>
                                <label class="check"><input type="checkbox" name="trip_types[]" value="<?= $type ?>"<?= isTicked($form["trip_types"], $type) ?>> <?= $type ?></label>
                            <?php endforeach; ?>
                            <small class="field-error" id="tripTypesError"><?= signupError($errors, "tripTypes") ?></small>
                        </div>
                    </fieldset>

                    <fieldset id="guidePart" class="<?= $form["role"] === "Guide" ? "" : "hidden" ?>">
                        <legend>Tour guide details</legend>
                        <div class="two-col">
                            <div class="field">
                                <label for="licenseNo">Guide licence no.</label>
                                <input type="text" id="licenseNo" name="licence_no" maxlength="8" placeholder="TG-12345" value="<?= htmlspecialchars($form["licence_no"]) ?>">
                                <small class="field-error" id="licenseNoError"><?= signupError($errors, "licenseNo") ?></small>
                            </div>
                            <div class="field">
                                <label for="yearsExp">Years of experience</label>
                                <input type="number" id="yearsExp" name="years_exp" min="0" max="40" placeholder="0 - 40" value="<?= htmlspecialchars($form["years_exp"]) ?>">
                                <small class="field-error" id="yearsExpError"><?= signupError($errors, "yearsExp") ?></small>
                            </div>
                        </div>
                        <div class="field">
                            <label for="region">Main region</label>
                            <select id="region" name="region">
                                <option value="">Choose a region</option>
                                <?php foreach (REGIONS as $region): ?>
                                    <option value="<?= htmlspecialchars($region) ?>"<?php if ($form["region"] === $region) echo " selected"; ?>><?= htmlspecialchars($region) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <small class="field-error" id="regionError"><?= signupError($errors, "region") ?></small>
                        </div>
                        <div class="field" id="languages">
                            <span class="label">Languages (pick at least one)</span>
                            <?php foreach (LANGUAGES as $language): ?>
                                <label class="check"><input type="checkbox" name="languages[]" value="<?= $language ?>"<?= isTicked($form["languages"], $language) ?>> <?= $language ?></label>
                            <?php endforeach; ?>
                            <small class="field-error" id="languagesError"><?= signupError($errors, "languages") ?></small>
                        </div>
                    </fieldset>

                    <fieldset id="providerPart" class="<?= $form["role"] === "Provider" ? "" : "hidden" ?>">
                        <legend>Service provider details</legend>
                        <div class="two-col">
                            <div class="field">
                                <label for="businessName">Business name</label>
                                <input type="text" id="businessName" name="business_name" maxlength="60" placeholder="e.g. Royal Beach Resort" value="<?= htmlspecialchars($form["business_name"]) ?>">
                                <small class="field-error" id="businessNameError"><?= signupError($errors, "businessName") ?></small>
                            </div>
                            <div class="field">
                                <label for="tradeNo">Trade licence no.</label>
                                <input type="text" id="tradeNo" name="trade_no" maxlength="10" placeholder="TRD-123456" value="<?= htmlspecialchars($form["trade_no"]) ?>">
                                <small class="field-error" id="tradeNoError"><?= signupError($errors, "tradeNo") ?></small>
                            </div>
                        </div>
                        <div class="field" id="partnerType">
                            <span class="label">We offer</span>
                            <label class="check"><input type="radio" name="offer_type" value="Hotel"<?php if ($form["offer_type"] === "Hotel") echo " checked"; ?>> Hotel / Resort</label>
                            <label class="check"><input type="radio" name="offer_type" value="Transport"<?php if ($form["offer_type"] === "Transport") echo " checked"; ?>> Bus / Ship</label>
                            <label class="check"><input type="radio" name="offer_type" value="Both"<?php if ($form["offer_type"] === "Both") echo " checked"; ?>> Both</label>
                            <small class="field-error" id="partnerTypeError"><?= signupError($errors, "partnerType") ?></small>
                        </div>
                        <div class="field">
                            <label for="address">Business address</label>
                            <textarea id="address" name="address" rows="2" maxlength="150" placeholder="Road, area, city"><?= htmlspecialchars($form["address"]) ?></textarea>
                            <small class="field-error" id="addressError"><?= signupError($errors, "address") ?></small>
                        </div>
                    </fieldset>

                    <div class="field" id="agreeBox">
                        <label class="check"><input type="checkbox" id="agree" name="agree" value="yes"<?php if ($form["agree"] === "yes") echo " checked"; ?>> I agree to the TRAVESTRO terms and
                            privacy policy</label>
                        <small class="field-error" id="agreeBoxError"><?= signupError($errors, "agreeBox") ?></small>
                    </div>

                    <div class="form-buttons">
                        <button type="submit" class="btn btn-coral">Create my account</button>
                        <a href="index.php?page=signup" class="btn btn-light">Start over</a>
                    </div>
                </form>

                <p class="switch-line">Already a member? <a href="index.php?page=signin">Sign in</a></p>
            </div>
        </main>
    </div>

<?php require __DIR__ . "/../partials/footer.php"; ?>
