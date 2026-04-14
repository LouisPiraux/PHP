<h1>carte pokémon</h1>
<?php foreach($pokemons as $pokemon) : ?>
    <div>
        <h2><?= $pokemon->nom_carte ?></h2>
        <h3><?= $pokemon->type_carte ?></h3>
    </div>
<?php endforeach ?>