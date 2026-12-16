<?php

function login(): void {}

login();

function itRequiresLogin(): void
{
    it('requires a login', fn () => true);
}
