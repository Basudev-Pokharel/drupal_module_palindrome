<?php

declare(strict_types=1);

namespace Drupal\palindrome_assignment_module\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Provides a palindrome_assignment_module form.
 */
final class PalindromeForm extends FormBase
{

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string
  {
    return 'palindrome_assignment_module_palindrome';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state): array
  {

    $form['string'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Enter text for checking below'),
      '#required' => TRUE,
      '#attributes' => [
        'placeholder' => $this->t('Enter Sting to check palindrome : '),
      ],
    ];

    $form['actions'] = [
      '#type' => 'actions',
      'submit' => [
        '#type' => 'submit',
        '#value' => $this->t('Check'),
      ],
    ];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function validateForm(array &$form, FormStateInterface $form_state): void
  {
    // @todo Validate the form here.
    // Example:
    // @code
    if (mb_strlen(trim($form_state->getValue('string'))) < 2) {
      $form_state->setErrorByName(
        'string',
        $this->t('The string should be at least 2 characters without trailing/leading white spaces.'),
      );
    }
    // @endcode
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state): void
  {
    $string = trim(strtolower($form_state->getValue('string')));
    $rev_string = strrev($string);
    if ($string === $rev_string) {
      $this->messenger()->addStatus($this->t('Congratulations your input is palindrome=' . $string));
      $form_state->setRedirect('palindrome_assignment_module.palindrome');
    } else {
      $this->messenger()->addStatus($this->t('Unfortunately, your input is not a palindrome!=' . $string));
      $form_state->setRedirect('palindrome_assignment_module.palindrome');
    }
  }
}
